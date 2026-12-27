<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\Idea;
use App\Models\Post;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * What waits for a yes in a workspace: ideas, posts and the content plan posts of every brand. The inbox and the
 * number in the menu both read it, so they always agree.
 */
class ListPendingApprovals
{
    /**
     * How many things wait for this user's decision.
     */
    public static function countFor(Workspace $workspace, User $user): int
    {
        $planPosts = self::planPosts($workspace, $user)->where('can_decide', true)->count();

        if (! $workspace->isApprover($user)) {
            return $planPosts;
        }

        return $planPosts + self::ideas($workspace)->count() + self::posts($workspace)->count();
    }

    /**
     * @return Builder<Idea>
     */
    public static function ideas(Workspace $workspace): Builder
    {
        return Idea::query()
            ->where('workspace_id', $workspace->id)
            ->where('approval_status', ApprovalStatus::Pending);
    }

    /**
     * @return Builder<Post>
     */
    public static function posts(Workspace $workspace): Builder
    {
        return Post::query()
            ->where('workspace_id', $workspace->id)
            ->whereNotNull('approval_requested_at')
            ->where('status', PostStatus::PendingApproval);
    }

    /**
     * The content plan posts still unanswered in the last round of their month, for the approver and the one who sent
     * the round. The emailed link expires; a signed-in approver can still answer here after that.
     *
     * @return Collection<int, array{item: ContentPlanItem, review: ContentPlanReview, can_decide: bool}>
     */
    public static function planPosts(Workspace $workspace, User $user): Collection
    {
        $isApprover = $workspace->isApprover($user);
        $reviews = ContentPlanReview::query()
            ->awaitingAnswers()
            ->whereHas('plan', fn (Builder $plan): Builder => $plan->where('workspace_id', $workspace->id))
            ->when(! $isApprover, fn (Builder $query): Builder => $query->where('sent_by', $user->id))
            ->with('sender:id,name')
            ->orderBy('sent_at')
            ->get();

        if ($reviews->isEmpty()) {
            return collect();
        }

        $items = ContentPlanItem::query()
            ->whereKey($reviews->flatMap(fn (ContentPlanReview $review): array => $review->unansweredItemIds())->all())
            ->where('status', ItemStatus::PendingReview)
            ->with(['images', 'plan.brand.socialAccount'])
            ->orderBy('publish_at')
            ->orderBy('position')
            ->get();
        $reviewByPlan = $reviews->keyBy('content_plan_id');

        return $items->toBase()->map(fn (ContentPlanItem $item): array => [
            'item' => $item,
            'review' => $reviewByPlan->get($item->content_plan_id),
            'can_decide' => $isApprover,
        ]);
    }
}
