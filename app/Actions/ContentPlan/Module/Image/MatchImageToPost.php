<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Finds the post an uploaded file belongs to. In the library the file name decides ("LX-P17_T4-03-02_19h.png": the post
 * of that day and hour, whatever its plan); inside one plan, or when the name says nothing, where the file sat in the
 * folder decides.
 *
 * Finds the post an uploaded file belongs to from where it sat in the folder: "Tháng 12/P01/banner.png" goes to P01.
 * The folder closest to the file wins; a file name that starts with a code ("P02_1.jpg") counts when no folder does.
 * "p1", "P01", "P01 - Noel" and "P-01" all name P01.
 */
class MatchImageToPost
{
    /**
     * @param  Collection<int, ContentPlanItem>  $items
     */
    public static function find(string $relativePath, Collection $items): ?ContentPlanItem
    {
        $byKey = $items->filter(fn (ContentPlanItem $item): bool => self::key($item->code) !== null)
            ->keyBy(fn (ContentPlanItem $item): string => (string) self::key($item->code));

        $segments = array_values(array_filter(preg_split('#[/\\\\]+#', $relativePath) ?: [], fn (string $part): bool => $part !== ''));
        $file = array_pop($segments);

        foreach (array_reverse($segments) as $folder) {
            $key = self::key($folder);

            if ($key !== null && $byKey->has($key)) {
                return $byKey->get($key);
            }
        }

        $key = $file === null ? null : self::key(pathinfo($file, PATHINFO_FILENAME));

        return $key !== null ? $byKey->get($key) : null;
    }

    /**
     * The post of a whole workspace a file belongs to: by its name first, else by its folder or code. Null while it is
     * ambiguous, so the image waits instead of landing on a guess.
     *
     * @param  Collection<int, ContentPlanItem>  $items  every post of the workspace, with plan.brand loaded
     * @param  array<string, list<string>>  $brandPrefixes  brand id => the prefixes of images already attached to it
     */
    public static function findInWorkspace(string $fileName, ?string $relativePath, Collection $items, array $brandPrefixes = []): ?ContentPlanItem
    {
        $parsed = ParseImageFileName::parse($fileName);

        if ($parsed !== null) {
            $found = self::byName($parsed, $items, $brandPrefixes);

            if ($found !== null) {
                return $found;
            }
        }

        return self::byFolderAcrossPlans($relativePath ?? $fileName, $items);
    }

    /**
     * @param  array{prefix: string|null, code: string, weekday: int, day: int, month: int, hour: int, minute: int|null, slide: int|null}  $parsed
     * @param  Collection<int, ContentPlanItem>  $items
     * @param  array<string, list<string>>  $brandPrefixes
     */
    public static function byName(array $parsed, Collection $items, array $brandPrefixes = []): ?ContentPlanItem
    {
        $now = now();

        $candidates = $items->filter(function (ContentPlanItem $item) use ($parsed, $now): bool {
            if ($item->publish_at === null || $item->status === ItemStatus::Published || $item->publish_at->lessThan($now)) {
                return false;
            }

            $local = $item->publish_at->setTimezone($item->plan->brand?->tz() ?? 'Asia/Ho_Chi_Minh');

            if ($local->day !== $parsed['day'] || $local->month !== $parsed['month'] || $local->hour !== $parsed['hour']) {
                return false;
            }

            return $parsed['minute'] === null || $local->minute === $parsed['minute'];
        })->values();

        if ($candidates->count() > 1) {
            $candidates = self::narrow($candidates, fn (ContentPlanItem $item): bool => $item->publish_at->setTimezone($item->plan->brand?->tz() ?? 'Asia/Ho_Chi_Minh')->dayOfWeekIso === $parsed['weekday']);
        }

        if ($candidates->count() > 1) {
            $candidates = self::narrow($candidates, fn (ContentPlanItem $item): bool => self::key($item->code) === self::key($parsed['code']));
        }

        if ($candidates->count() > 1 && $parsed['prefix'] !== null) {
            $prefix = $parsed['prefix'];
            $candidates = self::narrow($candidates, fn (ContentPlanItem $item): bool => self::initials((string) $item->plan->brand?->name) === $prefix);

            if ($candidates->count() > 1) {
                $candidates = self::narrow($candidates, fn (ContentPlanItem $item): bool => in_array($prefix, $brandPrefixes[$item->plan->brand_profile_id] ?? [], true));
            }
        }

        if ($candidates->count() > 1) {
            $nearestYear = $candidates->min(fn (ContentPlanItem $item): int => $item->publish_at->setTimezone($item->plan->brand?->tz() ?? 'Asia/Ho_Chi_Minh')->year);
            $candidates = $candidates->filter(fn (ContentPlanItem $item): bool => $item->publish_at->setTimezone($item->plan->brand?->tz() ?? 'Asia/Ho_Chi_Minh')->year === $nearestYear)->values();
        }

        return $candidates->count() === 1 ? $candidates->first() : null;
    }

    /**
     * The prefix of every named image already attached, per brand: it tells two brands apart when the same day and hour
     * hold a post of each.
     *
     * @return array<string, list<string>>
     */
    public static function brandPrefixes(string $workspaceId): array
    {
        $rows = ContentPlanImage::query()
            ->join('content_plans', 'content_plans.id', '=', 'content_plan_images.content_plan_id')
            ->where('content_plan_images.workspace_id', $workspaceId)
            ->whereNotNull('content_plan_images.content_plan_item_id')
            ->select('content_plans.brand_profile_id', DB::raw('content_plan_images.original_name'))
            ->distinct()
            ->get();

        $prefixes = [];

        foreach ($rows as $row) {
            $prefix = ParseImageFileName::parse((string) $row->original_name)['prefix'] ?? null;

            if ($prefix !== null) {
                $prefixes[(string) $row->brand_profile_id][] = $prefix;
            }
        }

        return array_map(fn (array $list): array => array_values(array_unique($list)), $prefixes);
    }

    /**
     * "Luxe Hotel" → "lh": the letters a brand's name starts its words with.
     */
    public static function initials(string $name): string
    {
        return Str::lower(collect(preg_split('/[^a-z0-9]+/i', Str::ascii($name)) ?: [])
            ->filter()
            ->map(fn (string $word): string => $word[0])
            ->implode(''));
    }

    /**
     * Keeps the candidates that pass the test, unless none does: a test that would leave nothing says nothing.
     *
     * @param  Collection<int, ContentPlanItem>  $candidates
     * @return Collection<int, ContentPlanItem>
     */
    private static function narrow(Collection $candidates, callable $test): Collection
    {
        $kept = $candidates->filter($test)->values();

        return $kept->isEmpty() ? $candidates : $kept;
    }

    /**
     * A folder or file name that starts with a code, in a workspace where several brands and months share codes: the
     * brand named in the path and the month ("Tháng 2") narrow it down, and it counts only when one post is left.
     *
     * @param  Collection<int, ContentPlanItem>  $items
     */
    private static function byFolderAcrossPlans(string $relativePath, Collection $items): ?ContentPlanItem
    {
        $segments = array_values(array_filter(preg_split('#[/\\\\]+#', $relativePath) ?: [], fn (string $part): bool => $part !== ''));
        $file = array_pop($segments);
        $keys = [];

        foreach (array_reverse($segments) as $folder) {
            $keys[] = self::key($folder);
        }

        $keys[] = $file === null ? null : self::key(pathinfo($file, PATHINFO_FILENAME));

        foreach (array_filter($keys) as $key) {
            $matches = $items->filter(fn (ContentPlanItem $item): bool => self::key($item->code) === $key)->values();

            if ($matches->isEmpty()) {
                continue;
            }

            $matches = self::narrow($matches, fn (ContentPlanItem $item): bool => self::flat((string) $item->plan->brand?->name) !== '' && str_contains(self::flat($relativePath), self::flat((string) $item->plan->brand?->name)));

            if ($matches->count() > 1 && preg_match('/(?:thang|month)[\s_-]*0*(\d{1,2})(?!\d)/i', Str::ascii($relativePath), $month) === 1) {
                $matches = self::narrow($matches, fn (ContentPlanItem $item): bool => $item->plan->month->month === (int) $month[1]);
            }

            return $matches->count() === 1 ? $matches->first() : null;
        }

        return null;
    }

    private static function flat(string $text): string
    {
        return Str::lower((string) preg_replace('/[^a-z0-9]/i', '', Str::ascii($text)));
    }

    /**
     * "P01 - Noel" → "p1"; null when the text does not start with letters then a number.
     */
    public static function key(?string $text): ?string
    {
        if ($text === null || preg_match('/^\s*([a-z]+)[\s_-]*0*(\d+)(?!\d)/iu', Str::ascii($text), $match) !== 1) {
            return null;
        }

        return Str::lower($match[1]).(int) $match[2];
    }
}
