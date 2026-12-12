<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Actions\Post\TrackLinksInContent;
use App\Models\TrackedLink;
use App\Models\TrackedLinkClick;
use App\Models\Workspace;
use App\Support\LinkSource;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Where visitors of the tracked links came from (Facebook feed, Messenger, a
 * copied link...), counted from the clicks the short links recorded.
 */
class BuildLinkSources
{
    public function __construct(private readonly TrackLinksInContent $tracking) {}

    /**
     * @param  Collection<int, string>  $accountIds  The Pages being viewed.
     * @return array{enabled: bool, total: int, sources: list<array{source: string, count: int, pct: float}>, links: list<array{url: string, post: string|null, clicks: int}>}
     */
    public function execute(Workspace $workspace, Collection $accountIds, int $days, string $timezone): array
    {
        // Clicks are recorded the moment they happen, so today counts (Facebook's own numbers lag a day).
        $end = CarbonImmutable::now($timezone);
        $start = $end->subDays($days - 1)->startOfDay();

        $clicks = TrackedLinkClick::query()
            ->join('tracked_links', 'tracked_links.id', '=', 'tracked_link_clicks.tracked_link_id')
            ->where('tracked_links.workspace_id', $workspace->id)
            ->whereIn('tracked_links.social_account_id', $accountIds->all())
            ->whereBetween('tracked_link_clicks.clicked_at', [$start->utc(), $end->utc()]);

        $bySource = (clone $clicks)
            ->select('tracked_link_clicks.source', DB::raw('count(*) as total'))
            ->groupBy('tracked_link_clicks.source')
            ->pluck('total', 'source');

        $total = (int) $bySource->sum();

        $sources = collect(LinkSource::SOURCES)
            ->map(fn (string $source): array => [
                'source' => $source,
                'count' => (int) ($bySource[$source] ?? 0),
                'pct' => $total > 0 ? round(((int) ($bySource[$source] ?? 0)) / $total * 100, 1) : 0.0,
            ])
            ->filter(fn (array $row): bool => $row['count'] > 0)
            ->sortByDesc('count')
            ->values()
            ->all();

        $top = (clone $clicks)
            ->select('tracked_links.id', DB::raw('count(*) as total'))
            ->groupBy('tracked_links.id')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'tracked_links.id');

        $links = TrackedLink::query()->with('post:id,content')->whereIn('id', $top->keys())->get()
            ->map(fn (TrackedLink $link): array => [
                'url' => $link->destination_url,
                'post' => $link->post?->content ? Str::limit(trim(strip_tags($link->post->content)), 70) : null,
                'clicks' => (int) $top[$link->id],
            ])
            ->sortByDesc('clicks')
            ->values()
            ->all();

        return [
            'enabled' => $this->tracking->enabled(),
            'total' => $total,
            'sources' => $sources,
            'links' => $links,
        ];
    }
}
