<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Enums\SocialAccount\Platform;
use App\Models\SocialAccount;
use App\Models\Workspace;

/**
 * Collects what the performance page shows (numbers of the period against the one
 * before, per Page, best day and format, top posts, where link clicks came from)
 * into plain text the chatbot reads. Everything is read on the server, so the
 * chatbot never relies on figures sent from the browser.
 */
class BuildPerformanceAdvisorContext
{
    public function __construct(
        private readonly BuildPerformanceDashboard $dashboard,
        private readonly BuildChannelScorecards $scorecards,
        private readonly BuildPerformanceInsights $insights,
        private readonly BuildFunnelClicks $funnelClicks,
        private readonly BuildLinkSources $linkSources,
    ) {}

    public function execute(Workspace $workspace, ?string $channelId, int $days, string $timezone): string
    {
        $channels = $workspace->socialAccounts()
            ->where('platform', Platform::Facebook)
            ->orderBy('display_name')
            ->get();

        $channel = $channels->firstWhere('id', $channelId);
        $selected = $channel === null ? $channels : collect([$channel]);

        if ($selected->isEmpty()) {
            return 'No Facebook Page is connected.';
        }

        $data = $this->dashboard->execute($workspace, $selected, $days, $timezone);
        $kpis = $data['kpis'] ?? null;

        if (! is_array($kpis) || ! ($kpis['has_data'] ?? false)) {
            return 'There is no data yet for this period. The Page has not been synced.';
        }

        $cards = $this->scorecards->execute($workspace, $channels, $days, $timezone);
        $summary = $this->scorecards->summary(
            collect($cards)->when($channel !== null, fn ($cards) => $cards->where('id', $channel->id))->values()->all(),
            $workspace,
            $days,
        );
        $clicks = $this->funnelClicks->execute($workspace, $selected, $days, $timezone);
        $sources = $this->linkSources->execute($workspace, $selected->pluck('id'), $days, $timezone);

        $lines = [];
        $lines[] = sprintf(
            'Period: %s to %s (%d days), compared with the %d days before. Pages: %s.',
            $data['range']['start'],
            $data['range']['end'],
            $days,
            $days,
            $selected->map(fn (SocialAccount $account): string => (string) ($account->display_name ?? $account->username))->implode(', '),
        );

        $lines[] = '';
        $lines[] = 'Totals (this period | previous period | change):';

        foreach ([
            'views' => 'Views',
            'viewers' => 'Viewers',
            'engagements' => 'Engagements (reactions, comments, shares, clicks)',
            'engagement_rate' => 'Engagement rate % (engagements / views)',
            'page_visits' => 'Page visits',
            'follows' => 'New follows',
            'net_follows' => 'Net new followers',
            'new_conversations' => 'New conversations',
        ] as $key => $label) {
            $lines[] = '- '.$label.': '.$this->metric($kpis[$key] ?? null);
        }

        $lines[] = sprintf(
            '- Views from followers: %s%%, from people who do not follow: %s%%',
            $kpis['views_from_followers_pct'] ?? 'n/a',
            $kpis['views_from_non_followers_pct'] ?? 'n/a',
        );
        $lines[] = '- Total followers now: '.($kpis['followers'] ?? 'n/a');

        $ownClicks = collect($clicks)->sum('current');
        $previousClicks = collect($clicks)->sum('previous');
        $lines[] = sprintf('- Clicks on post links/buttons: %d (previous %d)', $ownClicks, $previousClicks);

        $lines[] = '';
        $lines[] = 'Per Page this period (posts, views, engagements, engagement rate %, new follows, KPI goal score):';

        foreach ($cards as $card) {
            $lines[] = sprintf(
                '- %s: %d posts, %d views, %d engagements, rate %s%%, %d new follows, goal score %s',
                $card['name'],
                $card['posts'],
                $card['views'],
                $card['engagements'],
                $card['engagement_rate'] ?? 'n/a',
                $card['follows'],
                $card['score'] === null ? 'no goals set' : $card['score'].'%',
            );
        }

        $weekdays = collect($data['weekdays'] ?? [])->filter(fn (array $day): bool => $day['days'] > 0);

        if ($weekdays->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'Average per day by weekday (views, engagements):';

            foreach ($weekdays as $day) {
                $lines[] = sprintf(
                    '- %s: %.1f views, %.1f engagements',
                    __('performance.charts.weekdays_long.'.$day['weekday']),
                    $day['views'] / $day['days'],
                    $day['engagements'] / $day['days'],
                );
            }
        }

        if (! empty($data['formats'])) {
            $lines[] = '';
            $lines[] = 'Content formats (posts, average engagements per post, engagement rate %):';

            foreach ($data['formats'] as $format) {
                $lines[] = sprintf('- %s: %d posts, %s per post, rate %s%%', $this->formatName($format['type']), $format['posts'], $format['avg_engagements'], $format['engagement_rate'] ?? 'n/a');
            }
        }

        if (! empty($data['top_posts'])) {
            $lines[] = '';
            $lines[] = 'Top posts by engagement (views, engagements, clicks):';

            foreach (array_slice($data['top_posts'], 0, 5) as $post) {
                $lines[] = sprintf(
                    '- "%s" (%s): %s views, %s engagements, %s clicks',
                    mb_substr(trim((string) strtok((string) ($post['excerpt'] ?? ''), "\n")), 0, 90),
                    $post['channel'] ?? 'n/a',
                    $post['impressions'] ?? 'n/a',
                    $post['engagements'] ?? 'n/a',
                    $post['clicks'] ?? 'n/a',
                );
            }
        }

        if ($sources['total'] > 0) {
            $lines[] = '';
            $lines[] = 'Where clicks on post links came from ('.$sources['total'].' clicks):';

            foreach ($sources['sources'] as $source) {
                $lines[] = sprintf('- %s: %d (%s%%)', __('performance.link_sources.names.'.$source['source']), $source['count'], $source['pct']);
            }
        }

        $findings = $this->insights->execute($data, $cards, $summary, $timezone);

        if ($findings !== []) {
            $lines[] = '';
            $lines[] = 'Automatic findings already noticed:';

            foreach ($findings as $finding) {
                $lines[] = '- '.$this->finding($finding);
            }
        }

        return implode("\n", $lines);
    }

    /** @param  array{value: float|null, previous: float|null, change: float|null}|null  $metric */
    private function metric(?array $metric): string
    {
        if ($metric === null || $metric['value'] === null) {
            return 'n/a';
        }

        if ($metric['change'] === null && $metric['previous'] !== null && (float) $metric['previous'] === 0.0) {
            return sprintf('%s | 0 | n/a (nothing to compare with)', round($metric['value'], 2));
        }

        return sprintf(
            '%s | %s | %s',
            round($metric['value'], 2),
            $metric['previous'] === null ? 'n/a' : round($metric['previous'], 2),
            $metric['change'] === null ? 'n/a' : ($metric['change'] > 0 ? '+' : '').$metric['change'].'%',
        );
    }

    private function formatName(string $type): string
    {
        $key = 'performance.formats.'.$type;
        $label = __($key);

        return $label === $key ? $type : $label;
    }

    /** @param  array{key: string, params: array<string, mixed>}  $finding */
    private function finding(array $finding): string
    {
        $params = $finding['params'];

        if (isset($params['weekday'])) {
            $params['day'] = __('performance.charts.weekdays_long.'.$params['weekday']);
        }

        if (isset($params['type'])) {
            $params['format'] = $this->formatName((string) $params['type']);
        }

        if (isset($params['metric'])) {
            $params['goal'] = __('performance.goals.metrics.'.$params['metric']);
        }

        return __('performance.insights.'.$finding['key'], $params);
    }
}
