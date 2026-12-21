<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Invite\CreateMemberAccount;
use App\Actions\Invite\DeleteMemberAccount;
use App\Actions\Invite\ResetMemberPassword;
use App\Http\Requests\App\Invite\StoreMemberAccountRequest;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The user accounts a workspace admin manages for the people on the team: create
 * one (next to inviting), hand out a new password, delete it. Generated passwords
 * are answered once, to the admin's dialog, and never flashed into the session.
 */
class MemberAccountController extends Controller
{
    public function store(StoreMemberAccountRequest $request): JsonResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('inviteMember', $workspace);

        $created = CreateMemberAccount::execute(
            $request->user(),
            [
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                ...$request->memberAccess(),
            ],
            $request->memberWorkspaceIds($workspace),
        );

        return response()->json([
            'name' => $created['user']->name,
            'email' => $created['user']->email,
            'password' => $created['password'],
        ], Response::HTTP_CREATED);
    }

    public function resetPassword(Request $request, string $userId): JsonResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageTeam', $workspace);

        $member = $this->manageableMember($request, $workspace, $userId);

        abort_if(
            $this->isOutsideTheirReach($request->user(), $workspace, $member),
            Response::HTTP_FORBIDDEN,
            __('settings.members.errors.cannot_reset_account'),
        );

        return response()->json([
            'name' => $member->name,
            'email' => $member->email,
            'password' => ResetMemberPassword::execute($member),
        ]);
    }

    public function destroy(Request $request, string $userId): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;

        $this->authorize('manageTeam', $workspace);

        $member = $this->manageableMember($request, $workspace, $userId);

        // Deleting the account removes the member from every workspace of the
        // account, so the admin must be able to manage each of them.
        if ($this->isOutsideTheirReach($request->user(), $workspace, $member)) {
            return back()->withErrors(['member' => __('settings.members.errors.cannot_delete_account')]);
        }

        DeleteMemberAccount::execute($workspace->account, $member);

        session()->flash('flash.banner', __('settings.members.flash.account_deleted'));
        session()->flash('flash.bannerStyle', 'success');

        return back();
    }

    /**
     * Whether the member is in a workspace of the account that the admin cannot
     * manage, so acting on the whole account would reach past their rights.
     */
    private function isOutsideTheirReach(User $admin, Workspace $workspace, User $member): bool
    {
        return $member->workspaces()
            ->where('workspaces.account_id', $workspace->account_id)
            ->get()
            ->contains(fn (Workspace $memberWorkspace): bool => $admin->cannot('manageTeam', $memberWorkspace));
    }

    /**
     * A member of this workspace who belongs to its account, never the admin
     * themselves or the account owner. Another admin is only reachable by the
     * account owner.
     */
    private function manageableMember(Request $request, Workspace $workspace, string $userId): User
    {
        abort_if($userId === $request->user()->id, Response::HTTP_FORBIDDEN, __('settings.members.errors.cannot_manage_self'));
        abort_if($userId === $workspace->account?->owner_id, Response::HTTP_FORBIDDEN, __('settings.members.errors.cannot_manage_owner'));

        /** @var User $member */
        $member = $workspace->members()->findOrFail($userId);

        abort_unless($member->account_id === $workspace->account_id, Response::HTTP_NOT_FOUND);

        $memberIsAdmin = $member->workspaces()
            ->where('workspaces.account_id', $workspace->account_id)
            ->wherePivot('is_admin', true)
            ->exists();

        if ($memberIsAdmin) {
            abort_unless($request->user()->id === $workspace->account?->owner_id, Response::HTTP_FORBIDDEN, __('settings.members.errors.cannot_manage_admin'));
        }

        return $member;
    }
}
