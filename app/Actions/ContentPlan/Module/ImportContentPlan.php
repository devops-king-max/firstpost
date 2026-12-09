<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Enums\ContentPlan\ItemStatus;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanWeek;
use App\Support\ContentPlan\ContentPlanSheet;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Reads a planning sheet (Google Sheet tab or CSV with the same columns) into a brand's monthly plans:
 * the pillar legend, the week rows and every post row, split by the month of its publish date.
 * Importing again updates the sheet columns of a post (matched by its ID) and keeps the boss's
 * decision, the written caption and the images.
 */
class ImportContentPlan
{
    public const string BOSS_COLUMN = 'Duyệt ✓ / Góp ý của sếp';

    /**
     * @return array{months: list<string>, created: int, updated: int, skipped: list<string>}
     */
    public static function execute(BrandProfile $brand, string $csv): array
    {
        $rows = ContentPlanSheet::rows($csv);
        $headerIndex = ContentPlanSheet::headerIndex($rows);

        if ($headerIndex === null) {
            throw new InvalidContentPlanException(__('content_plans.import.no_header'));
        }

        $columns = ContentPlanSheet::columnMap($rows[$headerIndex]);
        $bossColumn = self::bossColumn($rows[$headerIndex]);
        $above = array_slice($rows, 0, $headerIndex);
        $rangeStart = ContentPlanSheet::rangeStart($above);
        $timezone = $brand->tz();
        $now = CarbonImmutable::now();

        self::importPillars($brand, $above);

        $result = ['months' => [], 'created' => 0, 'updated' => 0, 'skipped' => []];

        DB::transaction(function () use ($brand, $rows, $headerIndex, $columns, $bossColumn, $rangeStart, $timezone, $now, &$result): void {
            $weekLabel = null;
            $weeks = [];
            $plans = [];
            $positions = [];

            foreach (array_slice($rows, $headerIndex + 1) as $row) {
                $brief = ContentPlanSheet::brief($row, $columns);
                $code = Str::upper(trim($brief['row_key']));

                if ($code === '') {
                    $label = collect($row)->map(fn (string $cell): string => trim($cell))->first(fn (string $cell): bool => Str::startsWith(Str::upper($cell), 'TUẦN'));

                    if ($label !== null) {
                        $weekLabel = Str::squish($label);
                    }

                    continue;
                }

                $publishAt = ContentPlanSheet::publishAt($code, $brief['publish_cell'], $rangeStart, $timezone, $now);

                if ($publishAt === null) {
                    $result['skipped'][] = "{$code}: ".__('content_plans.import.bad_date', ['value' => $brief['publish_cell']]);

                    continue;
                }

                $month = $publishAt->setTimezone($timezone)->startOfMonth()->toDateString();
                $plan = $plans[$month] ??= ContentPlan::query()->firstOrCreate(
                    ['brand_profile_id' => $brand->id, 'month' => $month],
                    ['workspace_id' => $brand->workspace_id],
                );

                $weekId = null;

                if ($weekLabel !== null) {
                    $weekId = $weeks[$plan->id][$weekLabel] ??= ContentPlanWeek::query()->firstOrCreate(
                        ['content_plan_id' => $plan->id, 'label' => $weekLabel],
                        ['position' => $plan->weeks()->count()],
                    )->id;
                }

                $positions[$plan->id] = ($positions[$plan->id] ?? -1) + 1;

                $attributes = [
                    'content_plan_week_id' => $weekId,
                    'position' => $positions[$plan->id],
                    'publish_at' => $publishAt,
                    'pillar' => self::pillarCode($brief['pillar']),
                    'angle' => $brief['angle'] ?: null,
                    'hook' => $brief['hook'] ?: null,
                    'image_text' => $brief['image_text'] ?: null,
                    'caption_points' => $brief['caption_points'] ?: null,
                    'cta' => $brief['cta'] ?: null,
                    'why_now' => $brief['why_now'] ?: null,
                    'notes' => $brief['notes'] ?: null,
                    'post_url' => $brief['post_link'] ?: null,
                ];

                $item = ContentPlanItem::query()->where('content_plan_id', $plan->id)->where('code', $code)->first();

                if ($item === null) {
                    $boss = $bossColumn !== null ? trim($row[$bossColumn] ?? '') : '';

                    ContentPlanItem::query()->create([
                        ...$attributes,
                        'content_plan_id' => $plan->id,
                        'code' => $code,
                        'status' => ItemStatus::fromSheet($brief['status']),
                        'boss_approved' => Str::startsWith($boss, '✓'),
                        'boss_feedback' => filled(ltrim($boss, '✓ ')) ? ltrim($boss, '✓ ') : null,
                    ]);
                    $result['created']++;
                } else {
                    $item->update($attributes);
                    $result['updated']++;
                }

                $result['months'][] = $month;
            }
        });

        $result['months'] = array_values(array_unique($result['months']));
        sort($result['months']);

        return $result;
    }

    /**
     * "C2 – Năng lực, chuyên gia" → "C2".
     */
    public static function pillarCode(string $cell): ?string
    {
        return preg_match('/\bC\d+\b/u', $cell, $match) === 1 ? $match[0] : (filled(trim($cell)) ? Str::limit(trim($cell), 20, '') : null);
    }

    /**
     * The legend row above the header ("C1 · Chuyên môn & insight", …) fills the brand's pillars when it has none.
     *
     * @param  list<list<string>>  $above
     */
    private static function importPillars(BrandProfile $brand, array $above): void
    {
        if (filled($brand->pillars)) {
            return;
        }

        $pillars = collect($above)->flatten()
            ->map(fn (string $cell): string => Str::squish($cell))
            ->filter(fn (string $cell): bool => preg_match('/^C\d+\s*[·\-–]/u', $cell) === 1)
            ->map(function (string $cell): array {
                preg_match('/^(C\d+)\s*[·\-–]\s*(.+)$/u', $cell, $match);

                return ['code' => $match[1], 'name' => trim($match[2] ?? '')];
            })
            ->unique('code')
            ->sortBy('code', SORT_NATURAL)
            ->values();

        if ($pillars->isEmpty()) {
            return;
        }

        $brand->update(['pillars' => $pillars->map(fn (array $pillar, int $index): array => [
            ...$pillar,
            'color' => BrandProfile::PILLAR_COLORS[$index % count(BrandProfile::PILLAR_COLORS)],
            'share' => (int) round(100 / $pillars->count()),
        ])->all()]);
    }

    /**
     * @param  list<string>  $header
     */
    private static function bossColumn(array $header): ?int
    {
        foreach ($header as $index => $cell) {
            if (Str::startsWith(Str::squish($cell), 'Duyệt')) {
                return $index;
            }
        }

        return null;
    }
}
