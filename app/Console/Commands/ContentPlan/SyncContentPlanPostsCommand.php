<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\Module\Publish\AutoScheduleContentPlanItem;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanItem;
use Illuminate\Console\Command;

/**
 * Gives every approved post of the plans the post it shows in the calendar and Xuất bản: scheduled when it is
 * ready, a draft at its time while it still waits for its caption or images. Safe to run again.
 */
class SyncContentPlanPostsCommand extends Command
{
    protected $signature = 'content-plans:sync-posts';

    protected $description = 'Create the calendar posts of the approved content plan posts that have none';

    public function handle(): int
    {
        $count = 0;

        ContentPlanItem::query()
            ->whereIn('status', [ItemStatus::Approved, ItemStatus::Written, ItemStatus::HasMedia])
            ->whereNull('post_id')
            ->whereNotNull('publish_at')
            ->each(function (ContentPlanItem $item) use (&$count): void {
                AutoScheduleContentPlanItem::handle($item);
                $count++;
            });

        $this->info("{$count} post(s) checked.");

        return self::SUCCESS;
    }
}
