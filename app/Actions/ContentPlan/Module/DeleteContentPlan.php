<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Actions\ContentPlan\Module\Publish\PostForContentPlanItem;
use App\Actions\ContentPlan\Module\Publish\PublishContentPlanItem;
use App\Enums\Post\Status as PostStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Deletes a month's plan once it is no longer needed: its ideas, weeks, captions and reviews go with it, and so do the
 * draft and scheduled posts it put on the calendar, so nothing of it publishes later. A post already published stays,
 * on the network and in the calendar. Its design images go back to the image library, waiting to be attached again.
 */
class DeleteContentPlan
{
    /**
     * @throws RuntimeException when one of its posts is being published right now
     */
    public static function execute(ContentPlan $plan): void
    {
        $items = $plan->items()->with('post')->get();

        foreach ($items as $item) {
            if (self::isPublishing($item)) {
                throw new RuntimeException(__('content_plans.publish.busy', ['code' => $item->code]));
            }
        }

        DB::transaction(function () use ($plan, $items): void {
            foreach ($items as $item) {
                if ($item->post !== null && $item->post->status !== PostStatus::Published) {
                    PostForContentPlanItem::remove($item);
                }
            }

            ContentPlanImage::query()
                ->where('content_plan_id', $plan->id)
                ->update(['content_plan_id' => null, 'content_plan_item_id' => null]);

            $plan->delete();
        });
    }

    private static function isPublishing(ContentPlanItem $item): bool
    {
        if ($item->publishing_at?->gt(now()->subMinutes(PublishContentPlanItem::STUCK_MINUTES))) {
            return true;
        }

        return $item->post?->status === PostStatus::Publishing;
    }
}
