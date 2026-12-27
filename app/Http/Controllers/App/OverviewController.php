<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Overview\BuildOverviewChannels;
use App\Actions\Overview\BuildOverviewEngagement;
use App\Actions\Overview\ListThingsToActOn;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OverviewController extends Controller
{
    public function index(Request $request, BuildOverviewEngagement $engagement): Response
    {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        return Inertia::render('overview/Index', [
            'actions' => ListThingsToActOn::execute($workspace, $user),
            // not `channels`: that shared prop feeds the sidebar and the command palette
            'overviewChannels' => BuildOverviewChannels::execute($workspace, $user),
            'canConnectChannels' => $user->can('manageAccounts', $workspace),
            'engagement' => Inertia::defer(fn (): array => $engagement->execute($workspace, $user)),
        ]);
    }
}
