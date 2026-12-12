<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Review;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use Illuminate\Support\Facades\DB;

/**
 * Marks posts as approved by the boss from the table itself (the boss said yes outside the email link).
 * Only posts still waiting for an answer change; AI drafts have to become a plan first, and posts further
 * along the way keep their status.
 */
class ApproveContentPlanItems
{
    /** Statuses a post can be approved from. */
    public const array APPROVABLE = [ItemStatus::Planned, ItemStatus::PendingReview, ItemStatus::NeedsChanges];

    public static function approve(ContentPlanItem $item): bool
    {
        if (! in_array($item->status, self::APPROVABLE, true)) {
            return false;
        }

        $item->update(['status' => ItemStatus::Approved, 'boss_approved' => true]);
        $item->syncProgress();

        return true;
    }

    /**
     * Back to "Kế hoạch" (only while it is merely approved: written or illustrated posts keep their work).
     */
    public static function withdraw(ContentPlanItem $item): bool
    {
        if ($item->status !== ItemStatus::Approved) {
            return false;
        }

        $item->update(['status' => ItemStatus::Planned, 'boss_approved' => false]);

        return true;
    }

    /**
     * @return int the number of posts approved
     */
    public static function approveAll(ContentPlan $plan): int
    {
        return DB::transaction(function () use ($plan): int {
            $count = 0;

            foreach ($plan->items()->whereIn('status', self::APPROVABLE)->get() as $item) {
                $count += (int) self::approve($item);
            }

            return $count;
        });
    }
}
