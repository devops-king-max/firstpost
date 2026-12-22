<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * One scorecard per Facebook Page: what it did in the period, how that compares
 * with the period before, and how far along it is on the workspace's KPI goals.
 *
 * Goals are set once, per Page, for 28 days, and scaled to the period on screen.
 */
class BuildChannelScorecards
{
    /** KPI goals a workspace can set, each counted per Page. */
    public const array TARGET_KEYS = ['posts', 'views', 'engagements', 'follows'];

    public const int TARGET_BASE_DAYS = 28;

    /** At or above this share of the goals, a Page counts as having hit them. */
    public const int ACHIEVED_AT = 90;

    /** Below this share, a Page is behind. */
    public const int BEHIND_BELOW = 60;

    /**
     * @param  Collection<int, SocialAccount>  $accounts
     * @return list<array<string, mixed>>
     */
    public function execute(Workspace $workspace, Collection $accounts, int $days, string $timezone): array
    {
        if ($accounts->isEmpty()) {
            return [];
        }

        $end = CarbonImmutable::now($timezone)->subDay()->startOfDay();
        $start = $end->subDays($days - 1);
        $previousEnd = $start->subDay();
        $previousStart = $previousEnd->subDays($days - 1);
        $ids = $accounts->pluck('id')->all();

        $insights = AnalyticsPageDailyInsight::query()
            ->whereIn('social_account_id', $ids)
            ->whereBetween('date', [$previousStart->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy('social_account_id');

        $published = DB::table('analytics_publications')
            ->whereIn('social_account_id', $ids)
            ->whereBetween('provider_published_at', [$previousStart->utc(), $end->endOfDay()->utc()])
            ->get(['social_account_id', 'provider_published_at'])
            ->groupBy('social_account_id');

        $targets = $this->scaledTargets($workspace, $days);

        return $accounts->map(function (SocialAccount $account) use ($insights, $published, $start, $targets, $timezone): array {
            $rows = $insights->get($account->id, collect());
            $current = $rows->filter(fn (AnalyticsPageDailyInsight $row): bool => $row->date->toDateString() >= $start->toDateString());
            $before = $rows->reject(fn (AnalyticsPageDailyInsight $row): bool => $row->date->toDateString() >= $start->toDateString());

            $dates = $published->get($account->id, collect())->map(
                fn (object $row): CarbonImmutable => CarbonImmutable::parse($row->provider_published_at, 'UTC')->setTimezone($timezone),
            );
            $posts = $dates->filter(fn (CarbonImmutable $at): bool => $at->gte($start))->count();
            $previousPosts = $dates->count() - $posts;

            $values = [
                'posts' => (float) $posts,
                'views' => $this->sum($current, 'views'),
                'engagements' => $this->sum($current, 'engagements'),
                'follows' => $this->sum($current, 'follows'),
            ];
            $previousValues = [
                'posts' => (float) $previousPosts,
                'views' => $this->sum($before, 'views'),
                'engagements' => $this->sum($before, 'engagements'),
                'follows' => $this->sum($before, 'follows'),
            ];

            $progress = $this->progress($values, $targets);
            $score = $this->score($progress);

            return [
                'id' => $account->id,
                'name' => $account->display_name ?? $account->username,
                'avatar_url' => $account->avatar_url,
                'posts' => $posts,
                'views' => $values['views'],
                'engagements' => $values['engagements'],
                'engagement_rate' => $values['views'] > 0 ? round($values['engagements'] / $values['views'] * 100, 2) : null,
                'follows' => $values['follows'],
                'followers' => $current->sortBy(fn (AnalyticsPageDailyInsight $row): string => $row->date->toDateString())->last()?->metric('followers'),
                'last_post_at' => $dates->max()?->toIso8601String(),
                'has_data' => $current->isNotEmpty(),
                'changes' => collect(self::TARGET_KEYS)->mapWithKeys(fn (string $key): array => [
                    $key => $this->comparableChange($values[$key], $previousValues[$key], $previousValues['views']),
                ])->all(),
                'progress' => $progress,
                'score' => $score,
                'status' => $this->status($score),
            ];
        })->values()->all();
    }

    /**
     * The goals of the whole selection: every Page's numbers and goals added up.
     *
     * @param  list<array<string, mixed>>  $cards
     * @return array{metrics: array<string, array{value: float, target: int|null, pct: int|null}>, score: int|null, status: string|null}
     */
    public function summary(array $cards, Workspace $workspace, int $days): array
    {
        $targets = $this->scaledTargets($workspace, $days);
        $count = count($cards);

        $metrics = collect(self::TARGET_KEYS)->mapWithKeys(function (string $key) use ($cards, $targets, $count): array {
            $value = (float) collect($cards)->sum(fn (array $card): float => (float) $card[$key]);
            $target = isset($targets[$key]) ? $targets[$key] * $count : null;

            return [$key => [
                'value' => $value,
                'target' => $target,
                'pct' => $target ? (int) round($value / $target * 100) : null,
            ]];
        })->all();

        $score = $this->score($metrics);

        return ['metrics' => $metrics, 'score' => $score, 'status' => $this->status($score)];
    }

    /**
     * The goals as stored, per 28 days, scaled to the days on screen. Metrics without a goal are left out.
     *
     * @return array<string, int>
     */
    public function scaledTargets(Workspace $workspace, int $days): array
    {
        $stored = (array) ($workspace->performance_targets ?? []);

        return collect(self::TARGET_KEYS)
            ->filter(fn (string $key): bool => is_numeric($stored[$key] ?? null) && (float) $stored[$key] > 0)
            ->mapWithKeys(fn (string $key): array => [
                $key => max(1, (int) round((float) $stored[$key] * $days / self::TARGET_BASE_DAYS)),
            ])
            ->all();
    }

    /**
     * @param  array<string, float>  $values
     * @param  array<string, int>  $targets
     * @return array<string, array{value: float, target: int|null, pct: int|null}>
     */
    private function progress(array $values, array $targets): array
    {
        return collect(self::TARGET_KEYS)->mapWithKeys(fn (string $key): array => [$key => [
            'value' => $values[$key],
            'target' => $targets[$key] ?? null,
            'pct' => isset($targets[$key]) ? (int) round($values[$key] / $targets[$key] * 100) : null,
        ]])->all();
    }

    /**
     * Average share of the goals reached, each metric capped at 100 so one big number
     * cannot hide another that fell short. Null when no goals are set.
     *
     * @param  array<string, array{pct: int|null}>  $progress
     */
    private function score(array $progress): ?int
    {
        $shares = collect($progress)->pluck('pct')->filter(fn ($pct): bool => $pct !== null)->map(fn (int $pct): int => min($pct, 100));

        return $shares->isEmpty() ? null : (int) round($shares->avg());
    }

    private function status(?int $score): ?string
    {
        return match (true) {
            $score === null => null,
            $score >= self::ACHIEVED_AT => 'achieved',
            $score >= self::BEHIND_BELOW => 'on_track',
            default => 'behind',
        };
    }

    /** @param  Collection<int, AnalyticsPageDailyInsight>  $rows */
    private function sum(Collection $rows, string $key): float
    {
        return (float) $rows->sum(fn (AnalyticsPageDailyInsight $row): float => $row->metric($key) ?? 0);
    }

    /** No percentage against a previous period with too few views to mean anything. */
    private function comparableChange(float $value, float $previous, float $previousViews): ?float
    {
        if ($previousViews < BuildPerformanceDashboard::MIN_BASELINE_VIEWS) {
            return null;
        }

        return $this->change($value, $previous);
    }

    private function change(float $value, float $previous): ?float
    {
        if ($previous == 0.0) {
            return null;
        }

        return round(($value - $previous) / $previous * 100, 1);
    }
}
