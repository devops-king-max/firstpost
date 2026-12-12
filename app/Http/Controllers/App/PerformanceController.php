<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Analytics\Performance\BuildChannelScorecards;
use App\Actions\Analytics\Performance\BuildLinkSources;
use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use App\Actions\Analytics\Performance\RefreshRecentAnalytics;
use App\Enums\SocialAccount\Platform;
use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PerformanceController extends Controller
{
    public function index(
        Request $request,
        BuildPerformanceDashboard $dashboard,
        BuildChannelScorecards $scorecards,
        BuildLinkSources $linkSources,
    ): Response {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        $validated = $request->validate([
            'days' => ['nullable', 'integer', Rule::in(BuildPerformanceDashboard::RANGES)],
            'channel' => ['nullable', 'uuid'],
        ]);

        $timezone = $request->user()->timezone ?? config('app.timezone');
        $channels = $workspace->socialAccounts()
            ->where('platform', Platform::Facebook)
            ->orderBy('display_name')
            ->get();

        // No channel picked means every Facebook Page of the workspace, added up.
        $channel = $channels->firstWhere('id', data_get($validated, 'channel'));
        $selected = $channel === null ? $channels : collect([$channel]);
        $days = (int) (data_get($validated, 'days') ?? 28);

        $data = $dashboard->execute($workspace, $selected, $days, $timezone);
        $cards = $scorecards->execute($workspace, $channels, $days, $timezone);
        $summary = $scorecards->summary(
            collect($cards)->when($channel !== null, fn ($cards) => $cards->where('id', $channel->id))->values()->all(),
            $workspace,
            $days,
        );

        return Inertia::render('insights/Performance', [
            'facebookChannels' => $channels->map(fn (SocialAccount $account): array => [
                'id' => $account->id,
                'name' => $account->display_name ?? $account->username,
                'avatar_url' => $account->avatar_url,
            ])->values(),
            'filters' => [
                'channel' => $channel?->id,
                'days' => $days,
            ],
            'ranges' => BuildPerformanceDashboard::RANGES,
            'dashboard' => $data,
            'scorecards' => $cards,
            'goals' => [
                ...$summary,
                'base_days' => BuildChannelScorecards::TARGET_BASE_DAYS,
                'targets' => array_intersect_key((array) ($workspace->performance_targets ?? []), array_flip(BuildChannelScorecards::TARGET_KEYS)),
                'channels' => $selected->count(),
            ],
            // Where visitors of the posts' tracked short links came from.
            'linkSources' => $linkSources->execute($workspace, $selected->pluck('id'), $days, $timezone),
        ]);
    }

    /**
     * Sets the KPI goals every Page is measured against, counted per Page for 28 days.
     * A blank goal clears it.
     */
    public function updateTargets(Request $request): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('update', $workspace);

        $rules = collect(BuildChannelScorecards::TARGET_KEYS)
            ->mapWithKeys(fn (string $key): array => [$key => ['nullable', 'integer', 'min:1', 'max:100000000']])
            ->all();

        $validated = $request->validate($rules);

        $workspace->update([
            'performance_targets' => collect(BuildChannelScorecards::TARGET_KEYS)
                ->filter(fn (string $key): bool => filled($validated[$key] ?? null))
                ->mapWithKeys(fn (string $key): array => [$key => (int) $validated[$key]])
                ->all() ?: null,
        ]);

        return back()->with('flash.success', __('performance.goals.saved'));
    }

    /**
     * "Sync now": re-reads every channel of the workspace (followers, new posts,
     * the last week of post metrics, and Page insights) in the background.
     */
    public function sync(Request $request, RefreshRecentAnalytics $refresh): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        $validated = $request->validate(['channel' => ['nullable', 'uuid']]);

        $channels = $workspace->socialAccounts()
            ->connected()
            ->includedInAnalytics()
            ->when(data_get($validated, 'channel'), fn ($query, string $id) => $query->whereKey($id))
            ->get();

        abort_if(filled(data_get($validated, 'channel')) && $channels->isEmpty(), 404);

        $channels->each(fn (SocialAccount $channel): int => $refresh->execute($channel));

        return back()->with('flash.success', __('performance.sync_started'));
    }
}
