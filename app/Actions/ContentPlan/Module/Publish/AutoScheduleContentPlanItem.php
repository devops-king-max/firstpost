<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanItem;
use RuntimeException;

/**
 * Once the boss has approved a post it goes to the schedule by itself (no "Đặt lịch" click): scheduled as soon as it
 * has its caption, images, a future time and a connected Page, and until then a draft in the calendar at its time so
 * it is already visible. A post the boss takes back leaves the calendar. A post someone took off the calendar by hand
 * (Gỡ khỏi lịch, or deleting it in Xuất bản) stays off until it is scheduled by hand again.
 */
class AutoScheduleContentPlanItem
{
    /** The columns whose change can move the post in or out of the schedule. */
    public const array WATCHED = ['status', 'publish_at', 'caption', 'hashtags'];

    private static bool $running = false;

    public static function handle(ContentPlanItem $item): void
    {
        // the post and the item update each other: one pass at a time
        if (self::$running || $item->keep_off_calendar) {
            return;
        }

        self::$running = true;

        try {
            self::sync($item);
        } finally {
            self::$running = false;
        }
    }

    private static function sync(ContentPlanItem $item): void
    {
        // the copy in hand may be older than the row: the post link and the keep-off flag come from the database
        $row = ContentPlanItem::query()->whereKey($item->id)->first(['post_id', 'keep_off_calendar']);

        if ($row?->keep_off_calendar === true) {
            return;
        }

        $item->setAttribute('post_id', $row?->post_id);
        $item->syncOriginalAttribute('post_id');
        $item->unsetRelation('post');

        $item->loadMissing('plan.brand.socialAccount');

        if ($item->plan->brand->socialAccount === null) {
            return;
        }

        // a scheduled post still waiting follows what changed on the item (caption, time, images); a published or
        // failed one is left alone (a retry refreshes the failed one)
        if ($item->status === ItemStatus::Scheduled) {
            PostForContentPlanItem::refreshUnsent($item);

            return;
        }

        if (in_array($item->status, [ItemStatus::Published, ItemStatus::Failed], true)) {
            return;
        }

        if (! $item->status->isApproved()) {
            if ($item->post_id !== null) {
                PostForContentPlanItem::remove($item);
            }

            return;
        }

        if ($item->publish_at === null) {
            return;
        }

        if (ScheduleContentPlanItem::problems($item) === []) {
            try {
                ScheduleContentPlanItem::execute($item, null);
            } catch (RuntimeException) {
                PostForContentPlanItem::draft($item);
            }

            return;
        }

        PostForContentPlanItem::draft($item);
    }
}
