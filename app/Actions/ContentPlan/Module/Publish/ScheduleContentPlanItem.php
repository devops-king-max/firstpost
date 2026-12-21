<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Puts a post in the schedule: it goes out by itself at its publish time (Vietnam time unless the brand picked
 * another zone). Only a post that is approved, has its caption and has design images can be scheduled.
 */
class ScheduleContentPlanItem
{
    /**
     * What stops the post from being scheduled, in plain words; empty when it can be.
     *
     * @return list<string>
     */
    public static function problems(ContentPlanItem $item): array
    {
        if ($item->status === ItemStatus::Scheduled) {
            return [];
        }

        if ($item->status === ItemStatus::Published) {
            return [__('content_plans.publish.problem_published')];
        }

        $problems = [];

        if (! $item->status->isApproved()) {
            $problems[] = __('content_plans.publish.problem_approved');
        }

        if (blank($item->caption)) {
            $problems[] = __('content_plans.publish.problem_caption');
        }

        if (! ($item->relationLoaded('images') ? $item->images->isNotEmpty() : $item->images()->exists())) {
            $problems[] = __('content_plans.publish.problem_images');
        }

        if ($item->publish_at === null) {
            $problems[] = __('content_plans.publish.problem_date');
        } elseif ($item->publish_at->isPast()) {
            $problems[] = __('content_plans.publish.problem_past');
        }

        $page = PublishToFacebookPage::problem($item);

        if ($page !== null) {
            $problems[] = $page;
        }

        return $problems;
    }

    public static function execute(ContentPlanItem $item, ?User $user): void
    {
        $problems = self::problems($item);

        if ($problems !== []) {
            throw new RuntimeException(__('content_plans.publish.cannot_schedule', ['code' => $item->code, 'problems' => implode(' ', $problems)]));
        }

        if ($item->status === ItemStatus::Scheduled) {
            return;
        }

        // the status and the post change together: when the post cannot be made the item is not left scheduled
        // without one, where the plan's own publisher would send it
        try {
            DB::transaction(function () use ($item, $user): void {
                $item->update([
                    'status' => ItemStatus::Scheduled,
                    'scheduled_by' => $user?->id,
                    'publish_attempts' => 0,
                    'next_attempt_at' => null,
                    'publishing_at' => null,
                    'publish_error' => null,
                    'keep_off_calendar' => false,
                ]);

                PostForContentPlanItem::schedule($item->refresh(), $user);
            });
        } catch (Throwable $exception) {
            $item->refresh();

            throw $exception;
        }
    }

    /**
     * Takes the post out of the schedule; it goes back to "has images" until it is scheduled again.
     */
    public static function cancel(ContentPlanItem $item): void
    {
        if ($item->status !== ItemStatus::Scheduled) {
            throw new RuntimeException(__('content_plans.publish.not_scheduled', ['code' => $item->code]));
        }

        if ($item->publishing_at?->gt(now()->subMinutes(PublishContentPlanItem::STUCK_MINUTES))) {
            throw new RuntimeException(__('content_plans.publish.busy', ['code' => $item->code]));
        }

        $item->loadMissing('post');

        if ($item->post?->status === PostStatus::Publishing) {
            throw new RuntimeException(__('content_plans.publish.busy', ['code' => $item->code]));
        }

        $item->update(['keep_off_calendar' => true]);
        PostForContentPlanItem::remove($item);

        $item->update(['status' => ItemStatus::HasMedia, 'next_attempt_at' => null, 'publish_attempts' => 0, 'publish_error' => null]);
        $item->syncProgress();
    }

    /**
     * A post that failed after its attempts goes back in the schedule and is tried again at once.
     */
    public static function retry(ContentPlanItem $item, ?User $user): void
    {
        if ($item->status !== ItemStatus::Failed) {
            throw new RuntimeException(__('content_plans.publish.not_failed', ['code' => $item->code]));
        }

        // a failed post already counts as approved, so the checks run as they are, before anything changes
        // a post already due goes out at the next minute, so the "in the past" rule does not apply
        $problems = collect(self::problems($item))->reject(fn (string $problem): bool => $problem === __('content_plans.publish.problem_past'))->all();

        if ($problems !== []) {
            throw new RuntimeException(__('content_plans.publish.cannot_schedule', ['code' => $item->code, 'problems' => implode(' ', $problems)]));
        }

        try {
            DB::transaction(function () use ($item, $user): void {
                $item->update([
                    'status' => ItemStatus::Scheduled,
                    'scheduled_by' => $user?->id ?? $item->scheduled_by,
                    'publish_attempts' => 0,
                    'next_attempt_at' => null,
                    'publishing_at' => null,
                    'publish_error' => null,
                    'keep_off_calendar' => false,
                ]);

                if ($item->post_id !== null) {
                    PostForContentPlanItem::retry($item->refresh());

                    return;
                }

                PostForContentPlanItem::schedule($item->refresh(), $user);
            });
        } catch (Throwable $exception) {
            $item->refresh();

            throw $exception;
        }
    }

    /**
     * The posts of the plan that can be scheduled now, in publish order.
     *
     * @return Collection<int, ContentPlanItem>
     */
    public static function ready(ContentPlan $plan): Collection
    {
        return $plan->items()
            ->with('plan.brand.socialAccount', 'images')
            ->where('status', ItemStatus::HasMedia)
            ->orderBy('publish_at')
            ->orderBy('position')
            ->get()
            ->filter(fn (ContentPlanItem $item): bool => self::problems($item) === [])
            ->values();
    }
}
