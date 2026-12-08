<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Models\ContentPlanSource;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetContentPlanContextCommand extends Command
{
    protected $signature = 'content-plan:context
        {source : ID of the content plan}
        {context : What the brand is and does (industry, place, typical scenes); an empty string clears it}';

    protected $description = 'Describe the brand behind a content plan, so its images fit the page';

    public function handle(): int
    {
        $source = ContentPlanSource::query()->find((string) $this->argument('source'));

        if ($source === null) {
            $this->error('Content plan not found.');

            return self::FAILURE;
        }

        $context = Str::squish((string) $this->argument('context'));

        if (blank($context)) {
            $source->update(['brand_context' => null]);
            $this->info("Brand context of {$source->name} cleared.");

            return self::SUCCESS;
        }

        $source->update(['brand_context' => $context]);
        $this->info("Brand context of {$source->name} saved.");

        return self::SUCCESS;
    }
}
