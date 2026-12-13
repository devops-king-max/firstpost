<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanWeek;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * The order of a plan's rows: posts without a week first, then each week (by position) with its posts.
 * AI proposals the team has not picked are not rows of the plan, nor is a week holding only them.
 */
class ContentPlanOrder
{
    /**
     * @return list<array{week: ?ContentPlanWeek, items: Collection<int, ContentPlanItem>}>
     */
    public static function groups(ContentPlan $plan): array
    {
        $plan->loadMissing(['weeks', 'items']);
        $drafts = $plan->items->where('status', ItemStatus::AiDraft);
        $byWeek = $plan->items->where('status', '!=', ItemStatus::AiDraft)->groupBy(fn (ContentPlanItem $item): string => (string) $item->content_plan_week_id);
        $groups = [];

        if ($byWeek->has('')) {
            $groups[] = ['week' => null, 'items' => $byWeek->get('')->values()];
        }

        foreach ($plan->weeks as $week) {
            if (! $byWeek->has($week->id) && $drafts->contains('content_plan_week_id', $week->id)) {
                continue;
            }

            $groups[] = ['week' => $week, 'items' => $byWeek->get($week->id, collect())->values()];
        }

        return $groups;
    }

    /**
     * Applies the order the table was dragged into: each post belongs to the week row above it.
     *
     * @param  list<array{type: string, id: string}>  $rows
     */
    public static function apply(ContentPlan $plan, array $rows): void
    {
        $groups = collect(self::groups($plan->load(['weeks', 'items'])));
        $weekIds = $groups->pluck('week')->filter()->pluck('id')->all();
        $itemIds = $groups->flatMap(fn (array $group): Collection => $group['items'])->pluck('id')->all();
        $given = collect($rows);

        if ($given->where('type', 'week')->pluck('id')->sort()->values()->all() !== collect($weekIds)->sort()->values()->all()
            || $given->where('type', 'item')->pluck('id')->sort()->values()->all() !== collect($itemIds)->sort()->values()->all()) {
            throw ValidationException::withMessages(['rows' => __('content_plans.errors.stale_order')]);
        }

        DB::transaction(function () use ($rows): void {
            $week = null;
            $weekPosition = 0;
            $itemPosition = 0;

            foreach ($rows as $row) {
                if ($row['type'] === 'week') {
                    $week = $row['id'];
                    ContentPlanWeek::query()->whereKey($week)->update(['position' => $weekPosition++]);
                    $itemPosition = 0;

                    continue;
                }

                ContentPlanItem::query()->whereKey($row['id'])->update(['content_plan_week_id' => $week, 'position' => $itemPosition++]);
            }
        });
    }
}
