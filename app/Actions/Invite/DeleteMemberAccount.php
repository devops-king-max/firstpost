<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Models\Account;
use App\Models\User;
use App\Models\Workspace;

/**
 * Deletes a member's user account: they are removed from every workspace of the
 * account, and leaving the last one deletes them ({@see RemoveMember}), with the
 * same clean-up (API keys, MCP grants, media) as any member who is removed.
 */
class DeleteMemberAccount
{
    public static function execute(Account $account, User $member): void
    {
        $member->workspaces()
            ->where('workspaces.account_id', $account->id)
            ->with('account')
            ->get()
            ->each(fn (Workspace $workspace) => RemoveMember::execute($workspace, (string) $member->id));
    }
}
