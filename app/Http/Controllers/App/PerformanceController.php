<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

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
    public function index(Request $request, BuildPerformanceDashboard $dashboard): Response
    {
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
        $channel = $channels->firstWhere('id', data_get($validated, 'channel')) ?? $channels->first();
        $days = (int) (data_get($validated, 'days') ?? 28);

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
            'dashboard' => $dashboard->execute($workspace, $channel, $days, $timezone),
        ]);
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
