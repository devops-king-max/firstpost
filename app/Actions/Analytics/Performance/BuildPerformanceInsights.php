<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use Carbon\CarbonImmutable;

/**
 * Turns the dashboard's numbers into a few plain sentences: what went well, what
 * needs attention, and what to do next. Each finding is a translation key plus
 * its figures, so the page words it in the viewer's language.
 */
class BuildPerformanceInsights
{
    private const int MAX = 7;

    /**
     * @param  array<string, mixed>  $dashboard
     * @param  list<array<string, mixed>>  $cards
     * @param  array{score: int|null, status: string|null, metrics: array<string, mixed>}  $summary
     * @return list<array{level: string, key: string, params: array<string, string|int|float>}>
     */
    public function execute(array $dashboard, array $cards, array $summary, string $timezone): array
    {
        $kpis = $dashboard['kpis'] ?? null;

        if (! is_array($kpis) || ! ($kpis['has_data'] ?? false)) {
            return [];
        }

        $found = [];
        $add = function (string $level, string $key, array $params = []) use (&$found): void {
            $found[] = ['level' => $level, 'key' => $key, 'params' => $params];
        };

        $views = $kpis['views']['change'] ?? null;

        if ($views !== null && $views >= 10) {
            $add('good', 'views_up', ['percent' => abs($views)]);
        } elseif ($views !== null && $views <= -10) {
            $add('warn', 'views_down', ['percent' => abs($views)]);
        }

        $rate = $kpis['engagement_rate'] ?? [];

        if (($rate['value'] ?? null) !== null && ($rate['change'] ?? null) !== null) {
            if ($rate['change'] >= 10) {
                $add('good', 'rate_up', ['rate' => $rate['value'], 'percent' => abs($rate['change'])]);
            } elseif ($rate['change'] <= -10) {
                $add('warn', 'rate_down', ['rate' => $rate['value'], 'percent' => abs($rate['change'])]);
            }
        }

        $strangers = $kpis['views_from_non_followers_pct'] ?? null;

        if ($strangers !== null && $strangers >= 50) {
            $add('good', 'reach_new', ['percent' => $strangers]);
        } elseif ($strangers !== null && $strangers < 25) {
            $add('info', 'reach_followers_only', ['percent' => 100 - $strangers]);
        }

        $net = $kpis['net_follows']['value'] ?? null;

        if ($net !== null && $net > 0) {
            $add('good', 'followers_grew', ['count' => (int) $net]);
        } elseif ($net !== null && $net < 0) {
            $add('warn', 'followers_lost', ['count' => abs((int) $net)]);
        }

        $this->cadence($dashboard, $timezone, $add);
        $this->bestDay($dashboard, $add);
        $this->bestFormat($dashboard, $add);
        $this->goals($cards, $summary, $add);

        usort($found, fn (array $a, array $b): int => ['warn' => 0, 'good' => 1, 'info' => 2][$a['level']] <=> ['warn' => 0, 'good' => 1, 'info' => 2][$b['level']]);

        return array_slice($found, 0, self::MAX);
    }

    /** @param  callable(string, string, array<string, mixed>=): void  $add */
    private function cadence(array $dashboard, string $timezone, callable $add): void
    {
        $series = collect($dashboard['series'] ?? []);
        $total = (int) $series->sum('posts');

        if ($total === 0) {
            $add('warn', 'no_posts', ['days' => $dashboard['range']['days']]);

            return;
        }

        $last = $series->filter(fn (array $point): bool => $point['posts'] > 0)->last();
        $end = CarbonImmutable::parse($dashboard['range']['end'], $timezone);
        $gap = (int) CarbonImmutable::parse($last['date'], $timezone)->diffInDays($end);

        if ($gap >= 5) {
            $add('warn', 'posting_gap', ['days' => $gap]);
        }

        $days = (int) $dashboard['range']['days'];

        if ($days >= 28 && $total / $days * 7 < 2) {
            $add('info', 'post_more', ['posts' => round($total / $days * 7, 1)]);
        }
    }

    /** @param  callable(string, string, array<string, mixed>=): void  $add */
    private function bestDay(array $dashboard, callable $add): void
    {
        $best = collect($dashboard['weekdays'] ?? [])
            ->filter(fn (array $day): bool => $day['days'] >= 2 && $day['views'] > 0)
            ->sortByDesc('views')
            ->first();

        if ($best !== null) {
            $add('info', 'best_day', ['weekday' => $best['weekday']]);
        }
    }

    /** @param  callable(string, string, array<string, mixed>=): void  $add */
    private function bestFormat(array $dashboard, callable $add): void
    {
        $formats = collect($dashboard['formats'] ?? [])->filter(fn (array $format): bool => $format['posts'] >= 1);

        if ($formats->count() < 2) {
            return;
        }

        $best = $formats->sortByDesc('avg_engagements')->first();
        $worst = $formats->sortBy('avg_engagements')->first();

        if ($best['avg_engagements'] > 0 && $best['avg_engagements'] > $worst['avg_engagements']) {
            $add('info', 'best_format', ['type' => $best['type'], 'value' => $best['avg_engagements']]);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $cards
     * @param  callable(string, string, array<string, mixed>=): void  $add
     */
    private function goals(array $cards, array $summary, callable $add): void
    {
        $scored = collect($cards)->filter(fn (array $card): bool => $card['score'] !== null);

        if ($scored->isEmpty()) {
            $add('info', 'set_goals');

            return;
        }

        $behind = $scored->sortBy('score')->first();

        if ($behind['score'] < BuildChannelScorecards::BEHIND_BELOW) {
            $weakest = collect($behind['progress'])->filter(fn (array $metric): bool => $metric['pct'] !== null)->sortBy('pct')->keys()->first();
            $add('warn', 'goal_behind', ['channel' => $behind['name'], 'score' => $behind['score'], 'metric' => (string) $weakest]);
        }

        if (($summary['score'] ?? 0) >= 100) {
            $add('good', 'goals_met');
        }

        if ($scored->count() > 1) {
            $top = $scored->sortByDesc('score')->first();

            if ($top['score'] >= BuildChannelScorecards::ACHIEVED_AT) {
                $add('good', 'top_channel', ['channel' => $top['name'], 'score' => $top['score']]);
            }
        }
    }

    /** @param  array{key: string, params: array<string, mixed>}  $finding */
    public function sentence(array $finding): string
    {
        $params = $finding['params'];

        if (isset($params['weekday'])) {
            $params['day'] = __('performance.charts.weekdays_long.'.$params['weekday']);
        }

        if (isset($params['type'])) {
            $params['format'] = BuildPerformanceCharts::formatName((string) $params['type']);
        }

        if (isset($params['metric'])) {
            $params['goal'] = __('performance.goals.metrics.'.$params['metric']);
        }

        return __('performance.insights.'.$finding['key'], $params);
    }
}
