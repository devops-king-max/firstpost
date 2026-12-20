<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Support\ContentPlan\PlanDates;
use App\Support\ContentPlan\SimpleXlsx;
use App\Support\Export\CsvWriter;

/**
 * The plan laid out like the planning sheet (title, pillar legend, header, week rows, posts), as CSV or Excel.
 */
class ExportContentPlan
{
    public const array HEADER = [
        'ID', 'Ngày đăng', 'Trụ cột', 'Trạng thái', 'Angle', 'Tiêu đề / Hook', 'Gợi ý chữ trên ảnh',
        'Ý chính caption', 'CTA', 'Vì sao đăng lúc này', 'Lưu ý / cần xác nhận', 'Link bài đăng', ImportContentPlan::BOSS_COLUMN,
    ];

    /** Column widths of the Excel sheet, in characters, one per column of HEADER. */
    private const array WIDTHS = [8, 16, 24, 14, 26, 36, 30, 44, 26, 30, 30, 26, 26];

    private const string BRAND_COLOR = '#0F766E';

    private const string WEEK_FILL = '#E6F4F1';

    /**
     * @return list<list<string>>
     */
    public static function rows(ContentPlan $plan): array
    {
        return array_column(self::lines($plan), 'cells');
    }

    /**
     * Every line of the sheet with what it is, so the Excel file can style each kind.
     *
     * @return list<array{kind: 'title'|'legend'|'header'|'week'|'item', cells: list<string>, pillar: array{code: string, name: string, color?: string}|null}>
     */
    private static function lines(ContentPlan $plan): array
    {
        $plan->loadMissing(['brand', 'weeks', 'items']);
        $brand = $plan->brand;
        $pillars = collect($brand->pillars ?? [])->keyBy('code');

        $lines = [
            ['kind' => 'title', 'cells' => [PlanDates::title($plan)], 'pillar' => null],
            ['kind' => 'legend', 'cells' => ['', '', '', '', ...$pillars->map(fn (array $pillar): string => "{$pillar['code']} · {$pillar['name']}")->values()->all()], 'pillar' => null],
            ['kind' => 'header', 'cells' => self::HEADER, 'pillar' => null],
        ];

        foreach (ContentPlanOrder::groups($plan) as $group) {
            if ($group['week'] !== null) {
                $lines[] = ['kind' => 'week', 'cells' => ['', '', $group['week']->label], 'pillar' => null];
            }

            foreach ($group['items'] as $item) {
                $pillar = $pillars->get((string) $item->pillar);
                $lines[] = ['kind' => 'item', 'cells' => self::itemRow($item, $pillar, $brand->tz()), 'pillar' => $pillar];
            }
        }

        return $lines;
    }

    public static function csv(ContentPlan $plan): string
    {
        $stream = fopen('php://temp', 'r+');
        CsvWriter::start($stream);

        foreach (self::rows($plan) as $row) {
            CsvWriter::line($stream, $row);
        }

        rewind($stream);
        $csv = (string) stream_get_contents($stream);
        fclose($stream);

        return $csv;
    }

    public static function xlsx(ContentPlan $plan): string
    {
        $lines = self::lines($plan);
        $columns = count(self::HEADER);
        $rows = [];
        $layout = [
            'widths' => self::WIDTHS,
            'freezeRows' => 3,
            'autofilter' => ['row' => 2, 'columns' => $columns],
            'merges' => [['row' => 0, 'from' => 0, 'to' => $columns - 1]],
            'heights' => [0 => 30, 2 => 32],
            'rowStyles' => [],
            'cellStyles' => [],
        ];
        $pillarColors = collect($plan->brand->pillars ?? [])->pluck('color')->values()->all();

        foreach ($lines as $index => $line) {
            $rows[] = self::xlsxCells($line, $index, $columns, $layout);
            self::styleLine($line, $index, $pillarColors, $layout);
        }

        return SimpleXlsx::build($rows, PlanDates::title($plan), $layout);
    }

    /**
     * A week label reads from the first column in the sheet, so it spans the whole row.
     *
     * @param  array{kind: string, cells: list<string>, pillar: array<string, string>|null}  $line
     * @param  array<string, mixed>  $layout
     * @return list<string>
     */
    private static function xlsxCells(array $line, int $index, int $columns, array &$layout): array
    {
        if ($line['kind'] !== 'week') {
            return $line['cells'];
        }

        $layout['merges'][] = ['row' => $index, 'from' => 0, 'to' => $columns - 1];

        return [implode('', $line['cells'])];
    }

    /**
     * @param  array{kind: string, cells: list<string>, pillar: array<string, string>|null}  $line
     * @param  list<string|null>  $pillarColors
     * @param  array<string, mixed>  $layout
     */
    private static function styleLine(array $line, int $index, array $pillarColors, array &$layout): void
    {
        $border = ['border' => true, 'wrap' => true, 'valign' => 'top'];

        match ($line['kind']) {
            'title' => $layout['rowStyles'][$index] = ['bold' => true, 'size' => 16, 'color' => self::BRAND_COLOR, 'valign' => 'center'],
            'legend' => self::styleLegend($line, $index, $pillarColors, $layout),
            'header' => $layout['rowStyles'][$index] = ['bold' => true, 'color' => '#FFFFFF', 'fill' => self::BRAND_COLOR, 'border' => true, 'wrap' => true, 'valign' => 'center', 'align' => 'center'],
            'week' => $layout['rowStyles'][$index] = ['bold' => true, 'color' => self::BRAND_COLOR, 'fill' => self::WEEK_FILL, 'border' => true, 'valign' => 'center'],
            'item' => self::styleItem($line, $index, $border, $layout),
        };
    }

    /**
     * @param  array{kind: string, cells: list<string>, pillar: array<string, string>|null}  $line
     * @param  list<string|null>  $pillarColors
     * @param  array<string, mixed>  $layout
     */
    private static function styleLegend(array $line, int $index, array $pillarColors, array &$layout): void
    {
        $layout['rowStyles'][$index] = [];

        foreach ($pillarColors as $offset => $color) {
            $layout['cellStyles'][$index][4 + $offset] = ['bold' => true, 'fill' => $color, 'border' => true, 'wrap' => true, 'valign' => 'center', 'align' => 'center'];
        }
    }

    /**
     * @param  array{kind: string, cells: list<string>, pillar: array<string, string>|null}  $line
     * @param  array<string, mixed>  $border
     * @param  array<string, mixed>  $layout
     */
    private static function styleItem(array $line, int $index, array $border, array &$layout): void
    {
        $layout['rowStyles'][$index] = $border;
        $layout['cellStyles'][$index][0] = [...$border, 'bold' => true, 'align' => 'center'];
        $layout['cellStyles'][$index][1] = [...$border, 'bold' => true];

        $color = data_get($line, 'pillar.color');

        if (filled($color)) {
            $layout['cellStyles'][$index][2] = [...$border, 'fill' => $color];
        }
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
