<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Actions\Idea\MoveIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Models\Idea;
use Illuminate\Validation\ValidationException;

class RejectIdea
{
    public static function execute(Idea $idea): void
    {
        $updated = Idea::query()
            ->whereKey($idea->id)
            ->where('approval_status', ApprovalStatus::Pending->value)
            ->update(['approval_status' => ApprovalStatus::Rejected->value, 'approval_decided_at' => now()]);

        if ($updated === 0) {
            throw ValidationException::withMessages([
                'idea' => __('create.ideas.approval.errors.not_pending'),
            ]);
        }

        // Sent back for changes: the card returns to In Progress, where it can be edited and sent again.
        $inProgressId = ResolveIdeaWorkflowStages::execute($idea->workspace)['in_progress'];

        if ($inProgressId !== null && $idea->idea_stage_id !== $inProgressId) {
            MoveIdea::after($idea, $inProgressId, null);
        }
    }
}
