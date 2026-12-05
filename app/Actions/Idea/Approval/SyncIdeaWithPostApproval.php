<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Actions\Idea\MoveIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\Idea;
use App\Models\Post;

/**
 * Keeps the Create board card of a post group in step with the posts: once every post of the group is
 * decided, the card shows the outcome and, when approved, moves to "Done".
 */
class SyncIdeaWithPostApproval
{
    public static function execute(Post $post, bool $approved): void
    {
        if ($post->post_group_id === null) {
            return;
        }

        $idea = Idea::query()
            ->where('workspace_id', $post->workspace_id)
            ->where('approval_post_group_id', $post->post_group_id)
            ->where('approval_status', ApprovalStatus::Pending->value)
            ->first();

        if ($idea === null) {
            return;
        }

        $stillPending = Post::query()
            ->where('post_group_id', $post->post_group_id)
            ->where('status', PostStatus::PendingApproval->value)
            ->exists();

        if ($approved && $stillPending) {
            return;
        }

        $idea->update([
            'approval_status' => $approved ? ApprovalStatus::Approved : ApprovalStatus::Rejected,
            'approval_decided_at' => now(),
            'approval_feedback' => $post->approval_feedback ?? $idea->approval_feedback,
        ]);

        $doneStageId = ResolveIdeaWorkflowStages::doneStageId($idea->workspace);

        if ($approved && $doneStageId !== null && $idea->idea_stage_id !== $doneStageId) {
            MoveIdea::after($idea, $doneStageId, null);
        }
    }
}
