<?php

declare(strict_types=1);

namespace App\Observers;

use App\Actions\ContentPlan\Module\Publish\AutoScheduleContentPlanItem;
use App\Models\ContentPlanItem;

class ContentPlanItemObserver
{
    public function saved(ContentPlanItem $item): void
    {
        if ($item->wasRecentlyCreated || $item->wasChanged(AutoScheduleContentPlanItem::WATCHED)) {
            AutoScheduleContentPlanItem::handle($item);
        }
    }
}
