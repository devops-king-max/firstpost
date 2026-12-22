<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Analytics\Performance\BuildPerformanceInsights;
use App\Actions\Analytics\Performance\ReadPerformanceReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Insights\ShowPerformanceReviewRequest;
use Illuminate\Contracts\View\View;

/** The performance page's review as a printable sheet the browser saves as a PDF. */
class PerformanceReviewController extends Controller
{
    public function show(ShowPerformanceReviewRequest $request, ReadPerformanceReport $reports, BuildPerformanceInsights $insights): View
    {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        $report = $reports->execute(
            $workspace,
            $request->validated('channel'),
            (int) $request->validated('days', 28),
            $user->timezone ?? config('app.timezone'),
        );

        // The review never ranks the Pages against each other: each one is measured against its own goals.
        $findings = collect($insights->execute($report['dashboard'], $report['cards'], $report['summary'], $report['timezone']))
            ->reject(fn (array $finding): bool => $finding['key'] === 'top_channel')
            ->map(fn (array $finding): array => ['level' => $finding['level'], 'text' => $insights->sentence($finding)])
            ->groupBy('level');

        return view('performance-review', [
            'report' => $report,
            'findings' => $findings,
        ]);
    }
}
