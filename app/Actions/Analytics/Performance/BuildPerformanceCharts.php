<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Enums\Analytics\AdvisorChart;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/**
 * The charts shown under a chatbot answer. The model picks which ones; every number here is read
 * on the server, so a chart never carries a figure the model wrote.
 *
 * @phpstan-type Chart array{type: string, kind: 'compare'|'line'|'bars', title: string, unit: string|null, rows: list<array<string, mixed>>}
 */
class BuildPerformanceCharts
{
    private const int TOP_POSTS = 5;

    /**
     * Charts with nothing to draw are left out.
     *
     * @param  array<string, mixed>  $report  What ReadPerformanceReport returns.
     * @param  list<AdvisorChart>  $charts
     * @return list<array{type: string, kind: string, title: string, unit: string|null, rows: list<array<string, mixed>>}>
     */
    public function execute(array $report, array $charts): array
    {
        if (! $report['has_data']) {
            return [];
        }

        return collect($charts)
            ->map(fn (AdvisorChart $chart): array => ['type' => $chart->value, ...$this->chart($chart, $report)])
            ->filter(fn (array $chart): bool => filled($chart['rows']))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $report
     * @return array{kind: string, title: string, unit: string|null, rows: list<array<string, mixed>>}
     */
    private function chart(AdvisorChart $chart, array $report): array
    {
        $dashboard = $report['dashboard'];

        return match ($chart) {
            AdvisorChart::Overview => [
                'kind' => 'compare',
                'title' => __('performance.compare', ['days' => $report['days']]),
                'unit' => null,
                'rows' => $this->overview($dashboard['kpis']),
            ],
            AdvisorChart::Trend => [
                'kind' => 'line',
                'title' => __('performance.charts.trend'),
                'unit' => __('performance.charts.views'),
                'rows' => $this->trend($dashboard['series']),
            ],
            AdvisorChart::Weekdays => [
                'kind' => 'bars',
                'title' => __('performance.charts.weekday'),
                'unit' => __('performance.charts.avg_views'),
                'rows' => $this->weekdays($dashboard['weekdays']),
            ],
            AdvisorChart::Formats => [
                'kind' => 'bars',
                'title' => __('performance.formats.title'),
                'unit' => __('performance.formats.per_post'),
                'rows' => $this->formats($dashboard['formats']),
            ],
            AdvisorChart::Goals => [
                'kind' => 'bars',
                'title' => __('performance.goals.title'),
                'unit' => '%',
                'rows' => $this->goals($report['summary']['metrics']),
            ],
            AdvisorChart::Audience => [
                'kind' => 'bars',
                'title' => __('performance.charts.audience'),
                'unit' => '%',
                'rows' => $this->audience($dashboard['kpis']),
            ],
            AdvisorChart::Sources => [
                'kind' => 'bars',
                'title' => Str::ucfirst(__('performance.link_sources.total')),
                'unit' => null,
                'rows' => $this->sources($report['sources']['sources']),
            ],
            AdvisorChart::TopPosts => [
                'kind' => 'bars',
                'title' => __('performance.top_posts.title'),
                'unit' => __('performance.top_posts.engagements'),
                'rows' => $this->topPosts($dashboard['top_posts']),
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $kpis
     * @return list<array{label: string, value: float, previous: float|null, change: float|null}>
     */
    private function overview(array $kpis): array
    {
        return collect(['views', 'viewers', 'engagements', 'follows'])
            ->filter(fn (string $key): bool => data_get($kpis, "{$key}.value") !== null)
            ->map(fn (string $key): array => ['label' => __("performance.kpi.{$key}"), ...$kpis[$key]])
            ->values()
            ->all();
    }

    /**
     * @param  list<array<string, mixed>>  $series
     * @return list<array{label: string, value: float|null}>
     */
    private function trend(array $series): array
    {
        $points = collect($series);

        if ($points->whereNotNull('views')->count() < 2) {
            return [];
        }

        return $points->map(fn (array $point): array => ['label' => $point['date'], 'value' => $point['views']])->all();
    }

    /**
     * @param  list<array<string, mixed>>  $weekdays
     * @return list<array{label: string, value: float}>
     */
    private function weekdays(array $weekdays): array
    {
        return collect($weekdays)
            ->filter(fn (array $day): bool => $day['days'] > 0)
            ->map(fn (array $day): array => ['label' => __("performance.charts.weekdays.{$day['weekday']}"), 'value' => $day['views']])
            ->values()
            ->all();
    }

    /**
     * @param  list<array<string, mixed>>  $formats
     * @return list<array{label: string, value: float}>
     */
    private function formats(array $formats): array
    {
        return collect($formats)
            ->map(fn (array $format): array => ['label' => self::formatName($format['type']), 'value' => $format['avg_engagements']])
            ->all();
    }

    /**
     * @param  array<string, array{value: float, target: int|null, pct: int|null}>  $metrics
     * @return list<array{label: string, value: int}>
     */
    private function goals(array $metrics): array
    {
        return collect($metrics)
            ->filter(fn (array $metric): bool => $metric['pct'] !== null)
            ->map(fn (array $metric, string $key): array => ['label' => __("performance.goals.metrics.{$key}"), 'value' => $metric['pct']])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $kpis
     * @return list<array{label: string, value: float}>
     */
    private function audience(array $kpis): array
    {
        return collect([
            ['label' => __('performance.charts.followers'), 'value' => $kpis['views_from_followers_pct']],
            ['label' => __('performance.charts.non_followers'), 'value' => $kpis['views_from_non_followers_pct']],
        ])->whereNotNull('value')->values()->all();
    }

    /**
     * @param  list<array{source: string, count: int, pct: float}>  $sources
     * @return list<array{label: string, value: int}>
     */
    private function sources(array $sources): array
    {
        return collect($sources)
            ->map(fn (array $source): array => ['label' => __("performance.link_sources.names.{$source['source']}"), 'value' => $source['count']])
            ->all();
    }

    /**
     * @param  list<array<string, mixed>>  $posts
     * @return list<array{label: string, value: int}>
     */
    private function topPosts(array $posts): array
    {
        return collect($posts)
            ->filter(fn (array $post): bool => ($post['engagements'] ?? 0) > 0)
            ->take(self::TOP_POSTS)
            ->map(fn (array $post): array => ['label' => self::postTitle($post, 60), 'value' => $post['engagements']])
            ->values()
            ->all();
    }

    /** The first line of a post, or its format when it has no text. */
    public static function postTitle(array $post, int $limit): string
    {
        $line = Str::of((string) $post['excerpt'])->trim()->explode("\n")->first();

        if (blank($line)) {
            return self::formatName((string) ($post['content_type'] ?? 'other'));
        }

        return Str::limit(trim($line), $limit);
    }

    /** A format the app has no name for keeps the network's own word. */
    public static function formatName(string $type): string
    {
        if (Lang::has("performance.formats.{$type}")) {
            return __("performance.formats.{$type}");
        }

        return $type;
    }
}
