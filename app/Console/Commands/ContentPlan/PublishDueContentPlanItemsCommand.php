<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\Module\Publish\PublishContentPlanItem;
use App\Jobs\ContentPlan\PublishContentPlanItemJob;
use App\Models\ContentPlanItem;
use Illuminate\Console\Command;

/**
 * Every minute: publishes the scheduled posts whose time has come.
 */
class PublishDueContentPlanItemsCommand extends Command
{
    protected $signature = 'content-plans:publish-due';

    protected $description = 'Publish the scheduled content plan posts that are due';

    public function handle(): int
    {
        $ids = PublishContentPlanItem::claimDue();

        ContentPlanItem::query()->whereKey($ids)->get()->each(fn (ContentPlanItem $item) => PublishContentPlanItemJob::dispatch($item));

        $this->info(count($ids).' post(s) sent to publish.');

        return self::SUCCESS;
    }
}
