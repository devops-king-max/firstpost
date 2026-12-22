<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\BrandProfile;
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
     * Whether the user decides on something here: the workspace's approver, or the approver of one of its brands.
     */
    public static function isReviewer(Workspace $workspace, User $user): bool
    {
        if ($workspace->isApprover($user)) {
            return true;
        }

        return BrandProfile::query()
            ->where('workspace_id', $workspace->id)
            ->whereNotNull('approver_email')
            ->pluck('approver_email')
            ->contains(fn (string $email): bool => strcasecmp($email, (string) $user->email) === 0);
    }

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
     * The content plan posts still unanswered in the last round of their month, for the person the round was sent to
     * and the one who sent it. The emailed link expires; a signed-in approver can still answer here after that.
     *
     * @return Collection<int, array{item: ContentPlanItem, review: ContentPlanReview, can_decide: bool}>
     */
    public static function planPosts(Workspace $workspace, User $user): Collection
    {
        $reviews = ContentPlanReview::query()
            ->awaitingAnswers()
            ->whereHas('plan', fn (Builder $plan): Builder => $plan->where('workspace_id', $workspace->id))
            ->where(fn (Builder $query): Builder => $query
                ->whereLike('approver_email', (string) $user->email)
                ->orWhere('sent_by', $user->id))
            ->with('sender:id,name')
            ->orderBy('sent_at')
            ->get()
            ->filter(fn (ContentPlanReview $review): bool => $review->isFor($user) || $review->sent_by === $user->id);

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
            'can_decide' => $reviewByPlan->get($item->content_plan_id)->isFor($user),
        ]);
    }
}
