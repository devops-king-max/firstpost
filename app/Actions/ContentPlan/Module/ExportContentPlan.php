<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Support\ContentPlan\PlanDates;
use App\Support\ContentPlan\SimpleXlsx;

/**
 * The plan laid out like the planning sheet (title, pillar legend, header, week rows, posts), as CSV or Excel.
 */
class ExportContentPlan
{
    public const array HEADER = [
        'ID', 'Ngày đăng', 'Trụ cột', 'Trạng thái', 'Angle', 'Tiêu đề / Hook', 'Gợi ý chữ trên ảnh',
        'Ý chính caption', 'CTA', 'Vì sao đăng lúc này', 'Lưu ý / cần xác nhận', 'Link bài đăng', ImportContentPlan::BOSS_COLUMN,
    ];

    /**
     * @return list<list<string>>
     */
    public static function rows(ContentPlan $plan): array
    {
        $plan->loadMissing(['brand', 'weeks', 'items']);
        $brand = $plan->brand;
        $pillars = collect($brand->pillars ?? [])->keyBy('code');

        $rows = [[PlanDates::title($plan)], []];
        $rows[1] = ['', '', '', '', ...$pillars->map(fn (array $pillar): string => "{$pillar['code']} · {$pillar['name']}")->values()->all()];
        $rows[] = self::HEADER;

        foreach (ContentPlanOrder::groups($plan) as $group) {
            if ($group['week'] !== null) {
                $rows[] = ['', '', $group['week']->label];
            }

            foreach ($group['items'] as $item) {
                $rows[] = self::itemRow($item, $pillars->get((string) $item->pillar), $brand->tz());
            }
        }

        return $rows;
    }

    public static function csv(ContentPlan $plan): string
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, "\u{FEFF}");

        foreach (self::rows($plan) as $row) {
            fputcsv($stream, $row, escape: '');
        }

        rewind($stream);
        $csv = (string) stream_get_contents($stream);
        fclose($stream);

        return $csv;
    }

    public static function xlsx(ContentPlan $plan): string
    {
        return SimpleXlsx::build(self::rows($plan));
    }

    /**
     * @param  array{code: string, name: string}|null  $pillar
     * @return list<string>
     */
    private static function itemRow(ContentPlanItem $item, ?array $pillar, string $timezone): array
    {
        $boss = trim(($item->boss_approved ? '✓ ' : '').(string) $item->boss_feedback);

        return [
            $item->code,
            PlanDates::publishCell($item->publish_at, $timezone),
            $pillar !== null ? "{$pillar['code']} – {$pillar['name']}" : (string) $item->pillar,
            $item->status->label(),
            (string) $item->angle,
            (string) $item->hook,
            (string) $item->image_text,
            (string) $item->caption_points,
            (string) $item->cta,
            (string) $item->why_now,
            (string) $item->notes,
            (string) $item->post_url,
            $boss,
        ];
    }
}
