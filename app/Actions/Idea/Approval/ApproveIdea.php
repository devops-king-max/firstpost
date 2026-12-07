<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Actions\Idea\MoveIdea;
use App\Actions\Post\CreatePosts;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\QueuePosition;
use App\Enums\Post\Status as PostStatus;
use App\Models\Idea;
use App\Models\Post;
use App\Support\ContentPlan\PlannedTime;
use App\Support\PostApproval;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * The approver said yes: the idea becomes a post on each chosen channel, at the content plan's
 * planned time or else at the next free posting-schedule slot, and the idea moves to the Done column.
 */
class ApproveIdea
{
    /**
     * @return Collection<int, Post>
     */
    public static function execute(Idea $idea): Collection
    {
        // Claim the idea first so a double click cannot queue the post twice. Not wrapped in one
        // transaction: CreatePosts takes the channel queue lock, which must sit outside any transaction.
        $claimed = Idea::query()
            ->whereKey($idea->id)
            ->where('approval_status', ApprovalStatus::Pending->value)
            ->update(['approval_status' => ApprovalStatus::Approved->value, 'approval_decided_at' => now()]);

        if ($claimed === 0) {
            throw ValidationException::withMessages([
                'idea' => __('create.ideas.approval.errors.not_pending'),
            ]);
        }

        $idea->refresh();

        try {
            // The approver just said yes to this very post, so it is not held for approval again.
            $posts = PostApproval::asApproverDecision(fn (): Collection => self::createPosts($idea));
        } catch (Throwable $exception) {
            $idea->update(['approval_status' => ApprovalStatus::Pending, 'approval_decided_at' => null]);

            throw $exception;
        }

        $idea->update(['approval_post_group_id' => $posts->first()?->post_group_id]);

        $doneStageId = ResolveIdeaWorkflowStages::doneStageId($idea->workspace);

        if ($doneStageId !== null && $idea->idea_stage_id !== $doneStageId) {
            MoveIdea::after($idea, $doneStageId, null);
        }

        return $posts;
    }

    /**
     * A content plan idea keeps its planned time while it is still a few minutes ahead; any
     * other idea, or one approved after its planned time, takes the next free slot as before.
     *
     * @return array{scheduled_at: string}|array{queue: string}
     */
    private static function schedule(Idea $idea): array
    {
        if (PlannedTime::isSchedulable($idea->planned_publish_at)) {
            return ['scheduled_at' => $idea->planned_publish_at->toIso8601String()];
        }

        return ['queue' => QueuePosition::Next->value];
    }

    /**
     * @return Collection<int, Post>
     */
    private static function createPosts(Idea $idea): Collection
    {
        $requester = $idea->approvalRequester ?? $idea->user;

        if ($requester === null) {
            throw ValidationException::withMessages([
                'idea' => __('create.ideas.approval.errors.no_requester'),
            ]);
        }

        return CreatePosts::execute($idea->workspace, $requester, [
            'status' => PostStatus::Scheduled->value,
            ...self::schedule($idea),
            'content' => filled(trim((string) $idea->body)) ? (string) $idea->body : (string) $idea->title,
            'media' => array_values($idea->media ?? []),
            'destinations' => collect($idea->approval_channel_ids ?? [])
                ->map(fn (string $id): array => ['social_account_id' => $id])
                ->all(),
            'label_ids' => $idea->labels()->pluck('workspace_labels.id')->all(),
        ]);
    }
}
