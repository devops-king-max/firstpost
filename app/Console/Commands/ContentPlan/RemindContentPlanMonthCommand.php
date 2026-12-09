<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Mail\ContentPlanMonthReminder;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Support\ContentPlan\PlanMail;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

/**
 * On the 1st of each month, emails each brand's workspace owner when next month's plan is not
 * full yet (fewer posts than publishing slots), so the ideas can go to the boss in time.
 */
class RemindContentPlanMonthCommand extends Command
{
    protected $signature = 'content-plans:remind {--month= : Month to check (YYYY-MM), next month by default}';

    protected $description = 'Remind planners to prepare next month\'s content ideas';

    public function handle(): int
    {
        $sent = 0;

        BrandProfile::query()->with('workspace.owner')->each(function (BrandProfile $brand) use (&$sent): void {
            $month = $this->option('month') ?: CarbonImmutable::now($brand->tz())->addMonthNoOverflow()->format('Y-m');
            $owner = $brand->workspace?->owner;

            if ($owner === null) {
                return;
            }

            $plan = ContentPlan::query()->firstOrCreate(
                ['brand_profile_id' => $brand->id, 'month' => $month.'-01'],
                ['workspace_id' => $brand->workspace_id],
            );

            if ($plan->reminded_at !== null) {
                return;
            }

            $start = CarbonImmutable::parse($month.'-01', $brand->tz());
            $planned = $plan->items()->count();
            $slots = $planned + GenerateMonthlyIdeas::freeSlots($plan, $start, $start->endOfMonth())->count();

            if ($slots > 0 && $planned >= $slots) {
                return;
            }

            PlanMail::send($owner->email, new ContentPlanMonthReminder($brand, $owner, $month, $planned, max($slots, $planned)), $owner->preferredLocale());

            $plan->update(['reminded_at' => now()]);
            $sent++;
        });

        $this->info("Sent {$sent} reminder(s).");

        return self::SUCCESS;
    }
}
