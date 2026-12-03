<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Actions\Analytics\QueryLatestPublicationSnapshots;
use App\Actions\Analytics\ResolveAnalyticsAccountKey;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Everything the performance dashboard shows for one Facebook Page: the Page's
 * own insights over a period against the period before it, day by day, by
 * weekday, and its best posts.
 */
class BuildPerformanceDashboard
{
    public const array RANGES = [7, 28, 90];

    /** Metrics summed over the period. */
    private const array SUMMED = [
        'views', 'views_from_followers', 'views_from_non_followers', 'page_visits', 'follows', 'unfollows',
        'engagements', 'reactions', 'video_views', 'video_view_time_ms', 'new_conversations',
    ];

    public function __construct(
        private readonly QueryLatestPublicationSnapshots $snapshots,
        private readonly ResolveAnalyticsAccountKey $accountKeys,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function execute(Workspace $workspace, ?SocialAccount $account, int $days, string $timezone): array
    {
        $end = CarbonImmutable::now($timezone)->subDay()->startOfDay();
        $start = $end->subDays($days - 1);
        $previousEnd = $start->subDay();
        $previousStart = $previousEnd->subDays($days - 1);

        $base = [
            'range' => [
                'days' => $days,
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
                'previous_start' => $previousStart->toDateString(),
                'previous_end' => $previousEnd->toDateString(),
            ],
        ];

        if ($account === null) {
            return [...$base, 'kpis' => null, 'series' => [], 'weekdays' => [], 'top_posts' => [], 'synced_at' => null];
        }

        $rows = AnalyticsPageDailyInsight::query()
            ->where('social_account_id', $account->id)
            ->whereBetween('date', [$previousStart->toDateString(), $end->toDateString()])
            ->orderBy('date')
            ->get()
            ->keyBy(fn (AnalyticsPageDailyInsight $row): string => $row->date->toDateString());

        $current = $rows->filter(fn ($row, string $date): bool => $date >= $start->toDateString());
        $previous = $rows->filter(fn ($row, string $date): bool => $date <= $previousEnd->toDateString());

        return [
            ...$base,
            'kpis' => $this->kpis($current, $previous, $days, $end, $previousEnd),
            'series' => $this->series($current, $start, $end, $account, $timezone),
            'weekdays' => $this->weekdays($current),
            'top_posts' => $this->topPosts($workspace, $account, $start, $end, $timezone),
            'synced_at' => $rows->max('collected_at')?->toIso8601String(),
        ];
    }

    /**
     * @param  Collection<string, AnalyticsPageDailyInsight>  $current
     * @param  Collection<string, AnalyticsPageDailyInsight>  $previous
     * @return array<string, array{value: float|null, previous: float|null, change: float|null}|bool|int|null>
     */
    private function kpis(Collection $current, Collection $previous, int $days, CarbonImmutable $end, CarbonImmutable $previousEnd): array
    {
        $now = $this->totals($current);
        $before = $this->totals($previous);
        $metric = fn (?float $value, ?float $old): array => [
            'value' => $value,
            'previous' => $old,
            'change' => $this->change($value, $old),
        ];

        $viewers = $this->viewers($current, $days, $end);
        $previousViewers = $this->viewers($previous, $days, $previousEnd);
        $net = fn (array $totals): ?float => $totals['follows'] === null ? null : $totals['follows'] - ($totals['unfollows'] ?? 0);
        $rate = fn (array $totals): ?float => ($totals['views'] ?? 0) > 0 && $totals['engagements'] !== null
            ? round($totals['engagements'] / $totals['views'] * 100, 2)
            : null;
        $share = fn (?float $part): ?float => ($now['views'] ?? 0) > 0 && $part !== null ? round($part / $now['views'] * 100, 1) : null;
        $followers = $current->sortKeys()->last()?->metric('followers');

        return [
            'has_data' => $current->isNotEmpty(),
            'views' => $metric($now['views'], $before['views']),
            'views_from_followers_pct' => $share($now['views_from_followers']),
            'views_from_non_followers_pct' => $share($now['views_from_non_followers']),
            'viewers' => $metric($viewers['value'], $previousViewers['value']),
            'viewers_estimated' => $viewers['estimated'],
            'page_visits' => $metric($now['page_visits'], $before['page_visits']),
            'follows' => $metric($now['follows'], $before['follows']),
            'unfollows' => $metric($now['unfollows'], $before['unfollows']),
            'net_follows' => $metric($net($now), $net($before)),
            'followers' => $followers,
            'engagements' => $metric($now['engagements'], $before['engagements']),
            'reactions' => $metric($now['reactions'], $before['reactions']),
            'engagement_rate' => $metric($rate($now), $rate($before)),
            'video_views' => $metric($now['video_views'], $before['video_views']),
            'video_watch_seconds' => $metric(
                $now['video_view_time_ms'] === null ? null : round($now['video_view_time_ms'] / 1000),
                $before['video_view_time_ms'] === null ? null : round($before['video_view_time_ms'] / 1000),
            ),
            'new_conversations' => $metric($now['new_conversations'], $before['new_conversations']),
        ];
    }

    /**
     * @param  Collection<string, AnalyticsPageDailyInsight>  $rows
     * @return array<string, float|null>
     */
    private function totals(Collection $rows): array
    {
        $totals = [];

        foreach (self::SUMMED as $key) {
            $values = $rows->map(fn (AnalyticsPageDailyInsight $row): ?float => $row->metric($key))->filter(fn ($value) => $value !== null);
            $totals[$key] = $values->isEmpty() ? null : (float) $values->sum();
        }

        return $totals;
    }

    /**
     * Unique viewers over 7 or 28 days come from Meta's own rolling count on the
     * period's last day; other periods only have daily counts, summed as an estimate.
     *
     * @param  Collection<string, AnalyticsPageDailyInsight>  $rows
     * @return array{value: float|null, estimated: bool}
     */
    private function viewers(Collection $rows, int $days, CarbonImmutable $end): array
    {
        $rolling = match ($days) {
            7 => 'viewers_7d',
            28 => 'viewers_28d',
            default => null,
        };

        if ($rolling !== null) {
            $value = $rows->get($end->toDateString())?->metric($rolling);

            if ($value !== null) {
                return ['value' => $value, 'estimated' => false];
            }
        }

        $daily = $rows->map(fn (AnalyticsPageDailyInsight $row): ?float => $row->metric('viewers'))->filter(fn ($value) => $value !== null);

        return ['value' => $daily->isEmpty() ? null : (float) $daily->sum(), 'estimated' => true];
    }

    private function change(?float $value, ?float $previous): ?float
    {
        if ($value === null || $previous === null) {
            return null;
        }

        if ($previous == 0.0) {
            return $value > 0 ? 100.0 : 0.0;
        }

        return round(($value - $previous) / $previous * 100, 1);
    }

    /**
     * One point per day of the period, with the posts that went out that day.
     *
     * @param  Collection<string, AnalyticsPageDailyInsight>  $rows
     * @return list<array<string, mixed>>
     */
    private function series(Collection $rows, CarbonImmutable $start, CarbonImmutable $end, SocialAccount $account, string $timezone): array
    {
        $posts = DB::table('analytics_publications')
            ->where('social_account_id', $account->id)
            ->whereBetween('provider_published_at', [$start->utc(), $end->endOfDay()->utc()])
            ->pluck('provider_published_at')
            ->countBy(fn (string $at): string => CarbonImmutable::parse($at, 'UTC')->setTimezone($timezone)->toDateString());

        $points = [];

        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $date = $day->toDateString();
            $row = $rows->get($date);

            $points[] = [
                'date' => $date,
                'views' => $row?->metric('views'),
                'views_from_followers' => $row?->metric('views_from_followers'),
                'views_from_non_followers' => $row?->metric('views_from_non_followers'),
                'viewers' => $row?->metric('viewers'),
                'page_visits' => $row?->metric('page_visits'),
                'follows' => $row?->metric('follows'),
                'unfollows' => $row?->metric('unfollows'),
                'engagements' => $row?->metric('engagements'),
                'posts' => (int) ($posts[$date] ?? 0),
            ];
        }

        return $points;
    }

    /**
     * Average views and interactions per weekday, Monday first, to show which days work.
     *
     * @param  Collection<string, AnalyticsPageDailyInsight>  $rows
     * @return list<array{weekday: int, views: float, engagements: float, days: int}>
     */
    private function weekdays(Collection $rows): array
    {
        $grouped = $rows->groupBy(fn (AnalyticsPageDailyInsight $row): int => $row->date->dayOfWeekIso);

        return collect(range(1, 7))->map(function (int $weekday) use ($grouped): array {
            $days = $grouped->get($weekday, collect());
            $count = max($days->count(), 1);

            return [
                'weekday' => $weekday,
                'views' => round($days->sum(fn (AnalyticsPageDailyInsight $row): float => $row->metric('views') ?? 0) / $count, 1),
                'engagements' => round($days->sum(fn (AnalyticsPageDailyInsight $row): float => $row->metric('engagements') ?? 0) / $count, 1),
                'days' => $days->count(),
            ];
        })->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function topPosts(Workspace $workspace, SocialAccount $account, CarbonImmutable $start, CarbonImmutable $end, string $timezone): array
    {
        $rows = $this->snapshots
            ->execute($workspace->id, [$this->accountKeys->for($account)], $start, $end->endOfDay())
            ->select([
                'publication.id', 'publication.post_id', 'publication.excerpt', 'publication.permalink',
                'publication.provider_published_at', 'publication.preview_metadata',
                'metric.impressions_count', 'metric.reach_count', 'metric.reactions_count',
                'metric.comments_count', 'metric.shares_count', 'metric.engagement_count', 'metric.metrics',
            ])
            ->orderByRaw('COALESCE(metric.engagement_count, 0) DESC, COALESCE(metric.impressions_count, 0) DESC')
            ->limit(10)
            ->get();

        $pillars = DB::table('post_workspace_label')
            ->join('workspace_labels', 'workspace_labels.id', '=', 'post_workspace_label.workspace_label_id')
            ->whereIn('post_workspace_label.post_id', $rows->pluck('post_id')->filter()->all())
            ->whereNull('workspace_labels.deleted_at')
            ->get(['post_workspace_label.post_id', 'workspace_labels.name', 'workspace_labels.color', 'workspace_labels.pillar_code'])
            ->groupBy('post_id');

        return $rows->map(function (object $row) use ($pillars, $timezone): array {
            $clicks = data_get(json_decode((string) $row->metrics, true), 'clicks.value');
            $impressions = $row->impressions_count === null ? null : (int) $row->impressions_count;
            $engagements = $row->engagement_count === null ? null : (int) $row->engagement_count;

            return [
                'id' => $row->id,
                'excerpt' => $row->excerpt,
                'permalink' => $row->permalink,
                'thumbnail' => data_get(json_decode((string) $row->preview_metadata, true), 'thumbnail_url')
                    ?? data_get(json_decode((string) $row->preview_metadata, true), 'image_url'),
                'published_at' => $row->provider_published_at === null ? null : CarbonImmutable::parse($row->provider_published_at, 'UTC')->setTimezone($timezone)->toIso8601String(),
                'impressions' => $impressions,
                'reach' => $row->reach_count === null ? null : (int) $row->reach_count,
                'reactions' => $row->reactions_count === null ? null : (int) $row->reactions_count,
                'comments' => $row->comments_count === null ? null : (int) $row->comments_count,
                'shares' => $row->shares_count === null ? null : (int) $row->shares_count,
                'clicks' => is_numeric($clicks) ? (int) $clicks : null,
                'engagements' => $engagements,
                'engagement_rate' => $impressions ? round(($engagements ?? 0) / $impressions * 100, 1) : null,
                'labels' => collect($pillars->get($row->post_id, []))->map(fn (object $label): array => [
                    'name' => $label->name,
                    'color' => $label->color,
                    'code' => $label->pillar_code,
                ])->values()->all(),
            ];
        })->all();
    }
}
