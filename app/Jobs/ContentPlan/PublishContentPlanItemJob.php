<?php

declare(strict_types=1);

namespace App\Jobs\ContentPlan;

use App\Actions\ContentPlan\Module\Publish\PublishContentPlanItem;
use App\Models\ContentPlanItem;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;

/**
 * Publishes one claimed post to Facebook. The retries (3 tries in all, with a wait between) are the action's, not the queue's.
 */
#[DeleteWhenMissingModels]
class PublishContentPlanItemJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 600;

    public function __construct(public ContentPlanItem $item) {}

    public function handle(): void
    {
        PublishContentPlanItem::execute($this->item);
    }
}
