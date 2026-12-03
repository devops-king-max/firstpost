<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Enums\SocialAccount\Platform;
use App\Exceptions\Analytics\AnalyticsCollectionException;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Support\Analytics\AnalyticsAccessToken;
use App\Support\Analytics\MetaAnalyticsResponse;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Reads a Facebook Page's daily insights (the numbers Meta Business Suite shows
 * under "Insights") and stores one row per day.
 *
 * Every metric is read on its own: Graph refuses a whole request when one metric
 * in it is unknown, and Meta retires Page metrics often. A refused metric is
 * skipped; a refused token (authentication, rate limit) stops the sync.
 */
class SyncFacebookPageInsights
{
    /** Graph allows at most 93 days per daily insights read. */
    public const int MAX_DAYS = 90;

    /** Daily metrics: stored key => Graph metric. */
    public const array DAILY = [
        'viewers' => 'page_total_media_view_unique',
        'page_visits' => 'page_views_total',
        'follows' => 'page_daily_follows_unique',
        'unfollows' => 'page_daily_unfollows_unique',
        'followers' => 'page_follows',
        'engagements' => 'page_post_engagements',
        'reactions' => 'page_actions_post_reactions_total',
        'video_views' => 'page_video_views',
        'video_view_time_ms' => 'page_video_view_time',
        'new_conversations' => 'page_messages_new_conversations_unique',
    ];

    /** Rolling unique viewers, which cannot be summed from daily values. */
    public const array ROLLING = [
        'viewers_7d' => 'week',
        'viewers_28d' => 'days_28',
    ];

    /** @var list<string> */
    private array $skipped = [];

    /**
     * @return array{days: int, skipped: list<string>}
     */
    public function execute(SocialAccount $account, CarbonImmutable $since, CarbonImmutable $until): array
    {
        if ($account->platform !== Platform::Facebook) {
            throw new \InvalidArgumentException('Page insights are only read for Facebook Pages.');
        }

        AnalyticsCollectionException::unlessGranted($account, 'read_insights');

        $this->skipped = [];
        $since = $since->startOfDay();
        $until = $until->startOfDay();

        if ($since->diffInDays($until) > self::MAX_DAYS) {
            $since = $until->subDays(self::MAX_DAYS);
        }

        /** @var array<string, array<string, float>> $days date => metrics */
        $days = [];

        $views = $this->read($account, 'page_media_view', 'day', $since, $until, ['breakdown' => 'is_from_followers']);

        foreach ($views as $row) {
            $date = $this->dayOf($row);
            $value = (float) (is_numeric(data_get($row, 'value')) ? data_get($row, 'value') : 0);
            $key = match ((string) data_get($row, 'is_from_followers')) {
                '1' => 'views_from_followers',
                '0' => 'views_from_non_followers',
                default => null,
            };

            $days[$date]['views'] = ($days[$date]['views'] ?? 0) + $value;

            if ($key !== null) {
                $days[$date][$key] = ($days[$date][$key] ?? 0) + $value;
            }
        }

        foreach (self::DAILY as $key => $metric) {
            foreach ($this->read($account, $metric, 'day', $since, $until) as $row) {
                $days[$this->dayOf($row)][$key] = $this->numeric(data_get($row, 'value'));
            }
        }

        foreach (self::ROLLING as $key => $period) {
            foreach ($this->read($account, 'page_total_media_view_unique', $period, $since, $until) as $row) {
                $days[$this->dayOf($row)][$key] = $this->numeric(data_get($row, 'value'));
            }
        }

        $now = CarbonImmutable::now();

        foreach ($days as $date => $metrics) {
            AnalyticsPageDailyInsight::query()->updateOrCreate(
                ['social_account_id' => $account->id, 'date' => $date],
                [
                    'workspace_id' => $account->workspace_id,
                    'metrics' => $metrics,
                    'collected_at' => $now,
                ],
            );
        }

        return ['days' => count($days), 'skipped' => $this->skipped];
    }

    /**
     * @param  array<string, string>  $extra
     * @return list<array<string, mixed>>
     */
    private function read(
        SocialAccount $account,
        string $metric,
        string $period,
        CarbonImmutable $since,
        CarbonImmutable $until,
        array $extra = [],
    ): array {
        $response = Http::acceptJson()
            ->withToken(AnalyticsAccessToken::for($account))
            ->timeout(60)
            ->get($account->platform->graphApiUrl()."/{$account->platform_user_id}/insights", [
                'metric' => $metric,
                'period' => $period,
                'since' => $since->timestamp,
                'until' => $until->addDay()->timestamp,
                ...$extra,
            ]);

        try {
            MetaAnalyticsResponse::successful($response, "page insights {$metric}");
        } catch (AnalyticsCollectionException $exception) {
            if (! in_array($exception->category, ['permission', 'malformed'], true)) {
                throw $exception;
            }

            $this->skipped[] = $metric;
            Log::info('analytics.page_insight_skipped', ['metric' => $metric, 'reason' => $exception->getMessage()]);

            return [];
        }

        return array_values((array) data_get($response->json(), 'data.0.values', []));
    }

    /** A daily value ends at the next midnight (Pacific time), so the day is the one before its end. */
    private function dayOf(array $row): string
    {
        $end = data_get($row, 'end_time');

        return CarbonImmutable::parse((string) $end)->subDay()->toDateString();
    }

    /** Reactions come as {like: 3, love: 1}; other metrics as a plain number. */
    private function numeric(mixed $value): float
    {
        if (is_array($value)) {
            return (float) array_sum(array_filter($value, is_numeric(...)));
        }

        return is_numeric($value) ? (float) $value : 0.0;
    }
}
