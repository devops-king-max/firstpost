<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Enums\Idea\ApprovalStatus;
use App\Models\Idea;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Puts an idea in the approver's inbox (the Approvals page) and marks it pending.
 * The chosen channels are kept so approval can queue the post on them.
 */
class RequestIdeaApproval
{
    /**
     * @param  list<string>  $channelIds
     */
    public static function execute(Idea $idea, User $requester, array $channelIds): void
    {
        $workspace = $idea->workspace;
        $approverEmail = $workspace->idea_approver_email;

        if (blank($approverEmail)) {
            throw ValidationException::withMessages([
                'approver' => __('create.ideas.approval.errors.no_approver'),
            ]);
        }

        if (blank(trim((string) $idea->body)) && blank(trim((string) $idea->title))) {
            throw ValidationException::withMessages([
                'idea' => __('create.ideas.approval.errors.empty_idea'),
            ]);
        }

        $channels = SocialAccount::query()
            ->where('workspace_id', $workspace->id)
            ->whereIn('id', $channelIds)
            ->get();

        if ($channels->count() !== count(array_unique($channelIds))) {
            throw ValidationException::withMessages([
                'channel_ids' => __('create.ideas.approval.errors.unknown_channel'),
            ]);
        }

        $withoutSchedule = $channels->reject(fn (SocialAccount $channel): bool => $channel->hasPostingSchedule());

        if ($withoutSchedule->isNotEmpty()) {
            throw ValidationException::withMessages([
                'channel_ids' => __('create.ideas.approval.errors.no_schedule', [
                    'channels' => $withoutSchedule->map(fn (SocialAccount $channel): string => (string) $channel->accountDisplayName())->join(', '),
                ]),
            ]);
        }

        $idea->update([
            'approval_status' => ApprovalStatus::Pending,
            'approval_channel_ids' => $channels->pluck('id')->values()->all(),
            'approval_requested_by' => $requester->id,
            'approval_requested_at' => now(),
            'approval_decided_at' => null,
            'approval_post_group_id' => null,
            'approval_feedback' => null,
            'approval_edited' => false,
        ]);
    }
}
