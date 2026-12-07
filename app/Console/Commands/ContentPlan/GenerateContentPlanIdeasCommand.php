<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\QueueContentPlanGeneration;
use App\Enums\Idea\GenerationStatus;
use Illuminate\Console\Command;

class GenerateContentPlanIdeasCommand extends Command
{
    protected $signature = 'content-plan:generate
        {--idea= : ID of one content plan idea}
        {--source= : ID of one content plan}';

    protected $description = 'Queue the caption and image of content plan ideas that are pending or failed';

    public function handle(): int
    {
        $queued = QueueContentPlanGeneration::execute(
            [GenerationStatus::Pending, GenerationStatus::Failed],
            $this->option('source'),
            $this->option('idea'),
        );

        $this->info("{$queued} content plan idea(s) queued for generation.");

        return self::SUCCESS;
    }
}
