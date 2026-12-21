<?php

declare(strict_types=1);

namespace App\Observers;

use App\Actions\ContentPlan\Module\Publish\AutoScheduleContentPlanItem;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;

class ContentPlanItemObserver
{
    public function saved(ContentPlanItem $item): void
    {
        if ($item->wasRecentlyCreated || $item->wasChanged(AutoScheduleContentPlanItem::WATCHED)) {
            AutoScheduleContentPlanItem::handle($item);
        }
    }

    /**
     * The database removes an item's images with it, so their files go first, one by one.
     */
    public function deleting(ContentPlanItem $item): void
    {
        ContentPlanImage::deleteWithFiles(ContentPlanImage::query()->where('content_plan_item_id', $item->id));
    }
}
