<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\AccessToken\RevokeWorkspaceApiKeys;
use App\Actions\Invite\CreateInvite;
use App\Actions\Invite\DeleteInvite;
use App\Actions\Invite\RemoveMember;
use App\Http\Requests\App\Invite\StoreWorkspaceInviteRequest;
use App\Http\Requests\App\Invite\UpdateWorkspaceMemberRequest;
use App\Models\Invite;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\Response;

class WorkspaceInviteController extends Controller
{
    public function index(Request $request): InertiaResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageTeam', $workspace);

        return Inertia::render('settings/workspace/Members', [
            'workspace' => $workspace,
            'invites' => $workspace->invites()
                ->latest()
                ->get()
                ->map(fn (Invite $invite): array => [
                    'id' => $invite->id,
                    'email' => $invite->email,
                    'is_admin' => (bool) $invite->is_admin,
                    'requires_approval' => (bool) $invite->requires_approval,
                    'accept_url' => route('app.invites.show', $invite),
                ]),
            // The invite dialog lets an admin cover several workspaces at once.
            'workspaces' => $workspace->account
                ?->workspaces()
                ->orderBy('name')
                ->get()
                ->filter(fn (Workspace $candidate): bool => $request->user()->can('inviteMember', $candidate))
                ->map(fn (Workspace $candidate): array => [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                ])
                ->values()
                ?? [],
            'members' => $workspace->members()
                ->get()
                ->map(fn (User $member): array => [
                    'id' => $member->id,
                    'name' => $member->name,
                    'email' => $member->email,
                    'photo_url' => $member->photo_url,
                    'is_admin' => (bool) $member->pivot->is_admin,
                    'requires_approval' => (bool) $member->pivot->requires_approval,
                ]),
            'owner' => [
                'id' => $workspace->account?->owner?->id,
                'name' => $workspace->account?->owner?->name,
                'email' => $workspace->account?->owner?->email,
            ],
        ]);
    }

    public function store(StoreWorkspaceInviteRequest $request): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('inviteMember', $workspace);

        $existingInvite = $workspace->invites()
            ->forEmail($request->email)
            ->first();

        if ($existingInvite) {
            return back()->withErrors([
                'email' => __('settings.members.errors.invite_exists'),
            ]);
        }

        $workspaceIds = $request->invitableWorkspaceIds($workspace);

        // An existing user is invited like anyone else: accepting attaches the
        // workspaces they are still missing, or moves them onto this account
        // when they come from their own (AcceptInvite). Only an invite that
        // could not add anything is refused.
        $existing = User::query()
            ->whereLike('email', addcslashes($request->email, '%_\\'))
            ->first();

        if ($existing && $this->isMemberOfEvery($existing, $workspaceIds)) {
            return back()->withErrors([
                'email' => __('settings.members.errors.already_member'),
            ]);
        }

        CreateInvite::execute($workspace, [
            ...$request->validated(),
            ...$request->memberAccess(),
            'workspace_ids' => $workspaceIds,
        ]);

        session()->flash('flash.banner', __('settings.members.flash.invite_sent'));
        session()->flash('flash.bannerStyle', 'success');

        return back();
    }

    public function destroy(Request $request, Invite $invite): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageTeam', $workspace);

        if ($invite->account_id !== $workspace->account_id) {
            abort(Response::HTTP_NOT_FOUND);
        }

        DeleteInvite::execute($invite);

        session()->flash('flash.banner', __('settings.members.flash.invite_deleted'));
        session()->flash('flash.bannerStyle', 'success');

        return back();
    }

    public function removeMember(Request $request, string $userId): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageTeam', $workspace);

        if ($userId === $request->user()->id) {
            return back()->withErrors(['member' => __('settings.members.errors.cannot_remove_self')]);
        }

        if ($userId === $workspace->account?->owner_id) {
            return back()->withErrors(['member' => __('settings.members.errors.cannot_remove_owner')]);
        }

        RemoveMember::execute($workspace, $userId);

        session()->flash('flash.banner', __('settings.members.flash.member_removed'));
        session()->flash('flash.bannerStyle', 'success');

        return back();
    }

    public function updateMember(UpdateWorkspaceMemberRequest $request, string $userId): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;

        if ($userId === $request->user()->id) {
            return back()->withErrors(['is_admin' => __('settings.members.errors.cannot_change_own_access')]);
        }

        if ($userId === $workspace->account?->owner_id) {
            return back()->withErrors(['is_admin' => __('settings.members.errors.cannot_change_owner_access')]);
        }

        $workspace->members()->findOrFail($userId);

        $access = $request->memberAccess();

        $workspace->members()->updateExistingPivot($userId, $access);

        RevokeWorkspaceApiKeys::forUserUnlessAdmin($userId, $workspace, $access['is_admin']);

        return back();
    }

    /**
     * @param  list<string>  $workspaceIds
     */
    private function isMemberOfEvery(User $user, array $workspaceIds): bool
    {
        return Workspace::query()
            ->whereIn('id', $workspaceIds)
            ->get()
            ->every(fn (Workspace $workspace): bool => $workspace->hasMember($user));
    }
}
