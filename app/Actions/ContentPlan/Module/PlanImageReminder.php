<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
use App\Support\ContentPlan\PlanDates;
use Carbon\CarbonImmutable;

/**
 * The posts of a workspace that are about to go out with no image, and the design images still waiting in the library.
 * Published posts and AI proposals nobody picked are not posts waiting for an image.
 */
class PlanImageReminder
{
    public const int DAYS_AHEAD = 7;

    /**
     * Null when no post due in the next days lacks an image.
     *
     * @return array{count: int, soonest: array{brand: string, code: string, publish_cell: string}, waiting_images: int}|null
     */
    public static function execute(Workspace $workspace, CarbonImmutable $now): ?array
    {
        $posts = ContentPlanItem::query()
            ->join('content_plans', 'content_plans.id', '=', 'content_plan_items.content_plan_id')
            ->join('brand_profiles', 'brand_profiles.id', '=', 'content_plans.brand_profile_id')
            ->where('content_plans.workspace_id', $workspace->id)
            ->whereNotIn('content_plan_items.status', [ItemStatus::Published->value, ItemStatus::AiDraft->value])
            ->whereBetween('content_plan_items.publish_at', [$now, $now->addDays(self::DAYS_AHEAD)])
            ->whereDoesntHave('images')
            ->orderBy('content_plan_items.publish_at')
            ->orderBy('content_plan_items.position')
            ->get(['content_plan_items.code', 'content_plan_items.publish_at', 'brand_profiles.name as brand_name', 'brand_profiles.timezone as brand_timezone']);

        $soonest = $posts->first();

        if ($soonest === null) {
            return null;
        }

        $timezone = filled($soonest->brand_timezone) ? $soonest->brand_timezone : 'Asia/Ho_Chi_Minh';

        return [
            'count' => $posts->count(),
            'soonest' => [
                'brand' => $soonest->brand_name,
                'code' => $soonest->code,
                'publish_cell' => PlanDates::publishCell($soonest->publish_at, $timezone),
            ],
            'waiting_images' => ContentPlanImage::query()->where('workspace_id', $workspace->id)->whereNull('content_plan_item_id')->count(),
        ];
    }
}
