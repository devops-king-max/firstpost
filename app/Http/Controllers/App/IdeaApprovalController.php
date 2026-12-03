<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Idea\Approval\RequestIdeaApproval;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IdeaApprovalController extends Controller
{
    public function store(Request $request, Idea $idea): RedirectResponse
    {
        $this->authorize('update', $idea);

        $validated = $request->validate([
            'channel_ids' => ['required', 'array', 'min:1'],
            'channel_ids.*' => ['uuid', 'distinct'],
        ]);

        RequestIdeaApproval::execute($idea, $request->user(), $validated['channel_ids']);

        return back()->with('flash.success', __('create.ideas.approval.sent', [
            'email' => $idea->workspace->idea_approver_email,
        ]));
    }
}
