<?php

declare(strict_types=1);

namespace App\Jobs\ContentPlan;

use App\Actions\ContentPlan\Module\Caption\WriteContentPlanCaption;
use App\Models\ContentPlan;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Writes the captions of every approved post of a month that has none yet, one by one; the page polls the
 * plan's writing_status until it is cleared (done) or "failed" (with the posts left out in writing_error).
 */
#[DeleteWhenMissingModels]
class WriteContentPlanCaptions implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 1800;

    public function __construct(public ContentPlan $plan, public ?User $user = null) {}

    public function handle(): void
    {
        $failed = [];

        foreach (WriteContentPlanCaption::missing($this->plan) as $item) {
            try {
                WriteContentPlanCaption::execute($item, $this->user);
            } catch (Throwable $exception) {
                Log::warning('Content plan caption failed', ['item' => $item->id, 'error' => $exception->getMessage()]);
                $failed[] = $item->code.': '.Str::limit($exception->getMessage(), 120);
            }
        }

        $this->plan->update($failed === []
            ? ['writing_status' => null, 'writing_error' => null]
            : ['writing_status' => ContentPlan::AI_FAILED, 'writing_error' => __('content_plans.caption.some_failed', ['posts' => implode('; ', $failed)])]);
    }
}
