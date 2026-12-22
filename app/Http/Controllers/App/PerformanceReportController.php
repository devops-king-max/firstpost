<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Analytics\Performance\ExportPerformanceReport;
use App\Actions\Analytics\Performance\ReadPerformanceReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Insights\DownloadPerformanceReportRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** The performance page's numbers as an Excel file. */
class PerformanceReportController extends Controller
{
    public function show(DownloadPerformanceReportRequest $request, ReadPerformanceReport $reports, ExportPerformanceReport $export): StreamedResponse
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
        $range = $report['dashboard']['range'];

        return response()->streamDownload(
            function () use ($export, $report): void {
                echo $export->execute($report);
            },
            "performance-{$range['start']}-{$range['end']}.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }
}
