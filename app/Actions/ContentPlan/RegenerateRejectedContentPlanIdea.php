<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Enums\Idea\GenerationStatus;
use App\Jobs\ContentPlan\GenerateContentPlanIdea;
use App\Models\Idea;

/**
 * The approver sent a content plan idea back with feedback: it is written and drawn again with
 * that feedback and goes back to the inbox, up to the configured number of times. After that,
 * or without feedback, it stays rejected for a person to take over.
 */
class RegenerateRejectedContentPlanIdea
{
    public static function execute(Idea $idea): bool
    {
        if ($idea->content_plan_source_id === null) {
            return false;
        }

        $feedback = trim((string) $idea->approval_feedback);

        if (blank($feedback)) {
            return false;
        }

        if ($idea->regeneration_count >= (int) config('trypost.content_plan.max_regenerations')) {
            return false;
        }

        $idea->update([
            'regeneration_count' => $idea->regeneration_count + 1,
            'generation_status' => GenerationStatus::Pending,
        ]);

        GenerateContentPlanIdea::dispatch($idea, $feedback);

        return true;
    }
}
