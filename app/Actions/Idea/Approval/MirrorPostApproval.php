<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Actions\Idea\MoveIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\Idea;
use App\Models\Post;
use Illuminate\Support\Str;

/**
 * Keeps the ideas board in step with posts that wait for the approver (typically created through MCP or the API,
 * where no idea exists): the post gets a card in In Progress, which follows the decision.
 *
 * The card is only a mirror. The approval inbox lists the post itself, never the card, and the card cannot be
 * approved as an idea, so nothing is queued twice.
 */
class MirrorPostApproval
{
    public const int TITLE_LENGTH = 80;

    /**
     * The post just entered pending approval: put a card for it in In Progress.
     */
    public static function requested(Post $post): void
    {
        if ($post->status !== PostStatus::PendingApproval || Idea::query()->where('source_post_id', $post->id)->exists()) {
            return;
        }

        $requesterId = $post->approvalRequester()?->id ?? $post->user_id;

        $idea = Idea::query()->create([
            'workspace_id' => $post->workspace_id,
            'user_id' => $requesterId,
            'idea_stage_id' => ResolveIdeaWorkflowStages::execute($post->workspace)['in_progress'],
            'title' => self::title($post),
            'body' => $post->content,
            'approval_status' => ApprovalStatus::Pending,
            'approval_channel_ids' => array_values(array_filter([$post->social_account_id])),
            'approval_requested_by' => $requesterId,
            'approval_requested_at' => $post->approval_requested_at ?? now(),
            'source_post_id' => $post->id,
        ]);

        if ($idea->idea_stage_id !== null) {
            MoveIdea::after($idea, $idea->idea_stage_id, null);
        }
    }

    /**
     * The pending post was edited: its card shows the same text.
     */
    public static function edited(Post $post): void
    {
        Idea::query()
            ->where('source_post_id', $post->id)
            ->where('approval_status', ApprovalStatus::Pending->value)
            ->first()
            ?->update(['title' => self::title($post), 'body' => $post->content]);
    }

    /**
     * The approver said yes and the post is scheduled or going out: the card is done.
     */
    public static function approved(Post $post): void
    {
        $idea = self::pendingCard($post);

        if ($idea === null) {
            return;
        }

        $idea->update([
            'approval_status' => ApprovalStatus::Approved,
            'approval_decided_at' => now(),
            'approval_post_group_id' => $post->post_group_id,
        ]);

        self::moveTo($idea, ResolveIdeaWorkflowStages::doneStageId($post->workspace));
    }

    /**
     * The approver sent the post back: the card returns to In Progress with their feedback.
     * Call it before the post leaves pending approval, so the move to drafts is not read as a withdrawal.
     */
    public static function rejected(Post $post): void
    {
        $idea = self::pendingCard($post);

        if ($idea === null) {
            return;
        }

        $idea->update([
            'approval_status' => ApprovalStatus::Rejected,
            'approval_decided_at' => now(),
            'approval_feedback' => $post->approval_feedback,
        ]);

        self::moveTo($idea, ResolveIdeaWorkflowStages::execute($post->workspace)['in_progress']);
    }

    /**
     * The request left pending approval without a decision (its author took it back to drafts): the card goes away.
     */
    public static function withdrawn(Post $post): void
    {
        self::pendingCard($post)?->delete();
    }

    private static function pendingCard(Post $post): ?Idea
    {
        return Idea::query()
            ->where('source_post_id', $post->id)
            ->where('approval_status', ApprovalStatus::Pending->value)
            ->first();
    }

    private static function moveTo(Idea $idea, ?string $stageId): void
    {
        if ($stageId !== null && $idea->idea_stage_id !== $stageId) {
            MoveIdea::after($idea, $stageId, null);
        }
    }

    private static function title(Post $post): ?string
    {
        $firstLine = Str::of(strip_tags((string) $post->content))->trim()->before("\n")->squish();

        return $firstLine->isEmpty() ? null : $firstLine->limit(self::TITLE_LENGTH)->toString();
    }
}
