<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Enums\Idea\GenerationStatus;
use App\Jobs\ContentPlan\GenerateContentPlanIdea;
use App\Models\Idea;
use Illuminate\Database\Eloquent\Collection;

/**
 * Queues the caption and image of content plan ideas that still wait for them. A job already
 * queued for an idea is not queued twice (the job is unique per idea).
 */
class QueueContentPlanGeneration
{
    /**
     * @param  list<GenerationStatus>  $statuses
     */
    public static function execute(array $statuses, ?string $sourceId = null, ?string $ideaId = null): int
    {
        $queued = 0;

        Idea::query()
            ->whereNotNull('content_plan_source_id')
            ->whereIn('generation_status', array_map(fn (GenerationStatus $status): string => $status->value, $statuses))
            ->whereNull('approval_status')
            ->when(filled($sourceId), fn ($query) => $query->where('content_plan_source_id', $sourceId))
            ->when(filled($ideaId), fn ($query) => $query->whereKey($ideaId))
            ->chunkById(100, function (Collection $ideas) use (&$queued): void {
                foreach ($ideas as $idea) {
                    GenerateContentPlanIdea::dispatch($idea);
                    $queued++;
                }
            });

        return $queued;
    }
}
