<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Support\ContentPlan\SimpleXlsx;

/**
 * The performance report as an Excel file: totals against the previous period, goals, each Page, formats,
 * weekdays, top posts, link sources and every day, one section under the other. Numbers stay numbers in Excel.
 */
class ExportPerformanceReport
{
    private const string BRAND_COLOR = '#0F766E';

    private const string SECTION_FILL = '#E6F4F1';

    /** Column widths, in characters. */
    private const array WIDTHS = [44, 16, 16, 16, 16, 16, 16];

    /** @param  array<string, mixed>  $report  What ReadPerformanceReport returns. */
    public function execute(array $report): string
    {
        $rows = [];
        $styles = [];
        $range = $report['dashboard']['range'];
        $title = __('performance.chat.report.title');

        $rows[] = [$title];
        $styles[0] = ['bold' => true, 'size' => 16, 'color' => self::BRAND_COLOR, 'valign' => 'center'];
        $rows[] = [$report['pages']->map(fn ($page): string => (string) ($page->display_name ?? $page->username))->implode(', ')];
        $rows[] = [__('performance.range_dates', ['start' => $range['start'], 'end' => $range['end']])];
        $rows[] = [__('performance.compare', ['days' => $report['days']]).': '.__('performance.range_dates', ['start' => $range['previous_start'], 'end' => $range['previous_end']])];

        foreach ($this->sections($report) as $section) {
            if (blank($section['rows'])) {
                continue;
            }

            $rows[] = [];
            $styles[count($rows)] = ['bold' => true, 'color' => self::BRAND_COLOR, 'fill' => self::SECTION_FILL];
            $rows[] = [$section['title']];
            $styles[count($rows)] = ['bold' => true, 'color' => '#FFFFFF', 'fill' => self::BRAND_COLOR, 'wrap' => true, 'valign' => 'center'];
            $rows[] = $section['header'];
            array_push($rows, ...$section['rows']);
        }

        return SimpleXlsx::build($rows, $title, [
            'widths' => self::WIDTHS,
            'heights' => [0 => 28],
            'rowStyles' => $styles,
        ]);
    }

    /**
     * @param  array<string, mixed>  $report
     * @return list<array{title: string, header: list<string>, rows: list<list<string|int|float|null>>}>
     */
    private function sections(array $report): array
    {
        if (! $report['has_data']) {
            return [];
        }

        $dashboard = $report['dashboard'];
        $current = __('performance.range', ['days' => $report['days']]);
        $previous = __('performance.charts.previous');
        $views = __('performance.charts.views');
        $engagements = __('performance.charts.engagements');
        $follows = __('performance.charts.follows');
        $posts = __('performance.charts.posts');
        $rate = __('performance.kpi.engagement_rate').' (%)';

        return [
            [
                'title' => __('performance.compare', ['days' => $report['days']]),
                'header' => ['', $current, $previous, '%'],
                'rows' => $this->totals($dashboard['kpis']),
            ],
            [
                'title' => __('performance.goals.title'),
                'header' => ['', $current, __('performance.goals.title'), '%'],
                'rows' => collect($report['summary']['metrics'])
                    ->filter(fn (array $metric): bool => $metric['target'] !== null)
                    ->map(fn (array $metric, string $key): array => [__("performance.goals.metrics.{$key}"), $metric['value'], $metric['target'], $metric['pct']])
                    ->values()->all(),
            ],
            [
                'title' => __('performance.scoreboard.title'),
                'header' => [__('performance.scoreboard.channel'), $posts, $views, $engagements, $rate, $follows, __('performance.scoreboard.kpi').' (%)'],
                'rows' => collect($report['page_cards'])
                    ->map(fn (array $card): array => [$card['name'], $card['posts'], $card['views'], $card['engagements'], $card['engagement_rate'], $card['follows'], $card['score']])
                    ->all(),
            ],
            [
                'title' => __('performance.formats.title'),
                'header' => ['', $posts, $views, $engagements, $rate, __('performance.formats.per_post')],
                'rows' => collect($dashboard['formats'])
                    ->map(fn (array $format): array => [BuildPerformanceCharts::formatName($format['type']), $format['posts'], $format['impressions'], $format['engagements'], $format['engagement_rate'], $format['avg_engagements']])
                    ->all(),
            ],
            [
                'title' => __('performance.charts.weekday'),
                'header' => ['', __('performance.charts.avg_views'), __('performance.charts.avg_engagements')],
                'rows' => collect($dashboard['weekdays'])
                    ->filter(fn (array $day): bool => $day['days'] > 0)
                    ->map(fn (array $day): array => [__("performance.charts.weekdays_long.{$day['weekday']}"), $day['views'], $day['engagements']])
                    ->values()->all(),
            ],
            [
                'title' => __('performance.top_posts.title'),
                'header' => [__('performance.top_posts.post'), __('performance.top_posts.views'), __('performance.top_posts.reactions'), __('performance.top_posts.clicks'), __('performance.top_posts.engagements'), __('performance.top_posts.rate').' (%)'],
                'rows' => collect($dashboard['top_posts'])
                    ->map(fn (array $post): array => [BuildPerformanceCharts::postTitle($post, 120), $post['impressions'], $post['reactions'], $post['clicks'], $post['engagements'], $post['engagement_rate']])
                    ->all(),
            ],
            [
                'title' => __('performance.link_sources.total'),
                'header' => ['', __('performance.top_posts.clicks'), '%'],
                'rows' => collect($report['sources']['sources'])
                    ->map(fn (array $source): array => [__("performance.link_sources.names.{$source['source']}"), $source['count'], $source['pct']])
                    ->all(),
            ],
            [
                'title' => __('performance.charts.trend'),
                'header' => ['', $posts, $views, __('performance.charts.page_visits'), $engagements, $follows],
                'rows' => collect($dashboard['series'])
                    ->map(fn (array $day): array => [$day['date'], $day['posts'], $day['views'], $day['page_visits'], $day['engagements'], $day['follows']])
                    ->all(),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $kpis
     * @return list<list<string|float|null>>
     */
    private function totals(array $kpis): array
    {
        $labels = [
            'views' => __('performance.kpi.views'),
            'viewers' => __('performance.kpi.viewers'),
            'engagements' => __('performance.kpi.engagements'),
            'engagement_rate' => __('performance.kpi.engagement_rate').' (%)',
            'page_visits' => __('performance.kpi.page_visits'),
            'follows' => __('performance.kpi.follows'),
            'net_follows' => __('performance.kpi.net_follows'),
            'new_conversations' => __('performance.kpi.new_conversations'),
        ];

        return collect($labels)
            ->map(fn (string $label, string $key): array => [$label, $kpis[$key]['value'], $kpis[$key]['previous'], $kpis[$key]['change']])
            ->values()
            ->all();
    }
}
