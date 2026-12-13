<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Moves the proposals the team picked into the plan. One publishing time holds one post: a picked idea takes
 * the place of the idea already there, and the other proposals for its time are dropped.
 */
class AcceptContentPlanDrafts
{
    /**
     * @param  list<string>|null  $ids  the picked proposals, or all of them
     * @return int the number of ideas moved into the plan
     */
    public static function execute(ContentPlan $plan, ?array $ids = null): int
    {
        return DB::transaction(function () use ($plan, $ids): int {
            $picked = $plan->items()->where('status', ItemStatus::AiDraft)
                ->when($ids !== null, fn ($query) => $query->whereKey($ids))
                ->get();

            if ($picked->pluck('publish_at')->filter()->duplicates(fn ($at): string => $at->format('Y-m-d H:i'))->isNotEmpty()) {
                throw ValidationException::withMessages(['drafts' => __('content_plans.errors.time_taken')]);
            }

            foreach ($picked as $draft) {
                self::accept($plan, $draft);
            }

            self::tidyWeeks($plan);

            return $picked->count();
        });
    }

    private static function accept(ContentPlan $plan, ContentPlanItem $draft): void
    {
        $values = ['status' => ItemStatus::Planned];

        if ($draft->publish_at !== null) {
            $current = self::atSameTime($plan, $draft);

            if ($current->contains(fn (ContentPlanItem $item): bool => ! ReplaceContentPlanIdea::replaceable($item))) {
                throw ValidationException::withMessages(['drafts' => __('content_plans.errors.time_taken')]);
            }

            $replaced = $current->first();

            if ($replaced !== null) {
                $current->each->delete();
                $values += ['code' => $replaced->code, 'position' => $replaced->position, 'content_plan_week_id' => $replaced->content_plan_week_id];
            }

            $plan->items()->where('status', ItemStatus::AiDraft)->whereKeyNot($draft->id)->where('publish_at', $draft->publish_at)->get()->each->delete();
        }

        $draft->update($values);
    }

    /**
     * @return Collection<int, ContentPlanItem>
     */
    private static function atSameTime(ContentPlan $plan, ContentPlanItem $draft): Collection
    {
        return $plan->items()->where('status', '!=', ItemStatus::AiDraft)->where('publish_at', $draft->publish_at)->get();
    }

    private static function tidyWeeks(ContentPlan $plan): void
    {
        foreach ($plan->weeks()->where('label', 'like', '%Nháp AI')->with('items')->get() as $week) {
            if ($week->items->isEmpty()) {
                $week->delete();
            } elseif ($week->items->contains(fn (ContentPlanItem $item): bool => $item->status !== ItemStatus::AiDraft)) {
                $week->update(['label' => trim(str_replace('— Nháp AI', '', $week->label))]);
            }
        }
    }
}
