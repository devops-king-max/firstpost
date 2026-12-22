<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Enums\SocialAccount\Platform;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Illuminate\Support\Collection;

/**
 * Reads once everything the performance chatbot works from: the text the model reads,
 * the charts under its answer and the report file all come from this, so they always agree.
 */
class ReadPerformanceReport
{
    public function __construct(
        private readonly BuildPerformanceDashboard $dashboard,
        private readonly BuildChannelScorecards $scorecards,
        private readonly BuildFunnelClicks $funnelClicks,
        private readonly BuildLinkSources $linkSources,
    ) {}

    /**
     * `cards` holds every Page of the workspace, `page_cards` only the ones being viewed.
     *
     * @return array{
     *     days: int,
     *     timezone: string,
     *     pages: Collection<int, SocialAccount>,
     *     has_data: bool,
     *     dashboard: array<string, mixed>,
     *     cards: list<array<string, mixed>>,
     *     page_cards: list<array<string, mixed>>,
     *     summary: array<string, mixed>,
     *     clicks: array<string, array{current: int, previous: int}>,
     *     sources: array<string, mixed>,
     * }
     */
    public function execute(Workspace $workspace, ?string $channelId, int $days, string $timezone): array
    {
        $channels = $workspace->socialAccounts()
            ->where('platform', Platform::Facebook)
            ->orderBy('display_name')
            ->get();

        $channel = $channels->firstWhere('id', $channelId);
        $pages = $channels;

        if ($channel !== null) {
            $pages = collect([$channel]);
        }

        $dashboard = $this->dashboard->execute($workspace, $pages, $days, $timezone);
        $cards = $this->scorecards->execute($workspace, $channels, $days, $timezone);
        $pageCards = collect($cards)->whereIn('id', $pages->pluck('id')->all())->values()->all();

        return [
            'days' => $days,
            'timezone' => $timezone,
            'pages' => $pages,
            'has_data' => (bool) data_get($dashboard, 'kpis.has_data', false),
            'dashboard' => $dashboard,
            'cards' => $cards,
            'page_cards' => $pageCards,
            'summary' => $this->scorecards->summary($pageCards, $workspace, $days),
            'clicks' => $this->funnelClicks->execute($workspace, $pages, $days, $timezone),
            'sources' => $this->linkSources->execute($workspace, $pages->pluck('id'), $days, $timezone),
        ];
    }
}
