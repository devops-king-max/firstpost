<?php

declare(strict_types=1);

namespace App\Jobs\ContentPlan;

use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Models\ContentPlan;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Fills a month of the content plan with AI ideas in the background; the page polls the plan's
 * ai_status until it is cleared (done) or "failed" (with the reason in ai_error).
 */
#[DeleteWhenMissingModels]
class GenerateContentPlanMonth implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 600;

    public function __construct(public ContentPlan $plan, public ?string $guidance = null) {}

    public function handle(): void
    {
        try {
            GenerateMonthlyIdeas::execute($this->plan, $this->guidance);
            $this->plan->update(['ai_status' => null, 'ai_error' => null]);
        } catch (Throwable $exception) {
            Log::warning('Content plan AI ideas failed', ['plan' => $this->plan->id, 'error' => $exception->getMessage()]);
            $this->plan->update(['ai_status' => ContentPlan::AI_FAILED, 'ai_error' => Str::limit($exception->getMessage(), 500)]);
        }
    }
}
