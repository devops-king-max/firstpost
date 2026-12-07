<?php

declare(strict_types=1);

namespace App\Listeners\ContentPlan;

use App\Events\ContentPlan\ContentPlanIdeaImported;
use App\Jobs\ContentPlan\GenerateContentPlanIdea;

/**
 * A content plan row just became an idea: queue its caption and image.
 */
class GenerateImportedContentPlanIdea
{
    public function handle(ContentPlanIdeaImported $event): void
    {
        GenerateContentPlanIdea::dispatch($event->idea);
    }
}
