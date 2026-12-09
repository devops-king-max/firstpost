<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Models\ContentPlanItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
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
