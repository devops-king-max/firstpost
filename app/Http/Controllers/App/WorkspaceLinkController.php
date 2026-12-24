<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The link an email carries: it moves the user to the workspace the email is about, then to one of the fixed pages
 * the route allows.
 */
class WorkspaceLinkController extends Controller
{
    public function show(Request $request, Workspace $workspace, string $destination): RedirectResponse
    {
        $this->authorize('view', $workspace);
        $user = $request->user();

        abort_unless($user->belongsToWorkspace($workspace), 403);

        $user->switchWorkspace($workspace);

        return redirect()->route(match ($destination) {
            'approvals' => 'app.approvals.index',
            'overview' => 'app.overview',
            'calendar' => 'app.calendar',
            'channels' => 'app.workspace.channels',
        });
    }
}
