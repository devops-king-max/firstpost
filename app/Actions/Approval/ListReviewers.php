<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Collection;

/**
 * The members who decide on something in a workspace, by the rule of the Approvals menu.
 */
class ListReviewers
{
    /**
     * @return Collection<int, User>
     */
    public static function execute(Workspace $workspace): Collection
    {
        return $workspace->members()
            ->where('users.account_id', $workspace->account_id)
            ->get()
            ->filter(fn (User $member): bool => ListPendingApprovals::isReviewer($workspace, $member))
            ->values()
            ->toBase();
    }
}
