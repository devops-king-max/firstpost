<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use App\Models\ContentPlan;
use Carbon\CarbonInterface;

/**
 * Dates the way the planning sheets write them: "T3 08/12 · 20h", "CN 13/12 · 10h30", dd/mm/yyyy.
 */
class PlanDates
{
    public static function publishCell(?CarbonInterface $at, string $timezone): string
    {
        if ($at === null) {
            return '';
        }

        $local = $at->copy()->setTimezone($timezone);
        $weekday = $local->dayOfWeek === 0 ? 'CN' : 'T'.($local->dayOfWeek + 1);
        $time = $local->minute === 0 ? $local->format('G').'h' : $local->format('G').'h'.$local->format('i');

        return "{$weekday} {$local->format('d/m')} · {$time}";
    }

    /**
     * "First Post · SOCIAL CONTENT PLAN · 07/12/2026 – 28/02/2027": from the first to the last post of the
     * plan, or the whole month when it has no dated post yet.
     */
    public static function title(ContentPlan $plan): string
    {
        $timezone = $plan->brand->tz();
        $dates = $plan->items->pluck('publish_at')->filter();
        $from = $dates->min()?->setTimezone($timezone) ?? $plan->month;
        $to = $dates->max()?->setTimezone($timezone) ?? $plan->month->endOfMonth();

        return "{$plan->brand->name} · SOCIAL CONTENT PLAN · {$from->format('d/m/Y')} – {$to->format('d/m/Y')}";
    }
}
