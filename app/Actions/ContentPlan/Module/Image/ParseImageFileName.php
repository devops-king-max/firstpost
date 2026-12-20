<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use Illuminate\Support\Str;

/**
 * Reads the name the team gives a design image: "LX-P17_T4-03-02_19h.png" is brand prefix LX, post P17,
 * a Wednesday (T4), 3 February, 19:00. T2..T7 are Monday to Saturday and CN is Sunday; the hour may carry minutes
 * ("19h30") and a carousel slide may follow ("_slide-2"). Case and the separators (- _ space) do not matter.
 */
class ParseImageFileName
{
    private const string PATTERN = '/^\s*(?:(?<prefix>[a-z]+)[-_\s]+)?(?<code>[a-z]+\d+)[-_\s]+(?<weekday>t[2-7]|cn)[-_\s]+(?<day>\d{1,2})[-_.](?<month>\d{1,2})[-_\s]+(?<hour>\d{1,2})h(?<minute>\d{2})?(?!\d)(?:[-_\s]*(?:slide|s)[-_\s]*(?<slide>\d+))?/i';

    /**
     * @return array{prefix: string|null, code: string, weekday: int, day: int, month: int, hour: int, minute: int|null, slide: int|null}|null
     *                                                                                                                                         weekday is ISO (1 Monday … 7 Sunday); null when the name is not in the format
     */
    public static function parse(string $name): ?array
    {
        $base = Str::ascii(pathinfo(str_replace('\\', '/', $name), PATHINFO_FILENAME));

        if (preg_match(self::PATTERN, $base, $match) !== 1) {
            return null;
        }

        $day = (int) $match['day'];
        $month = (int) $match['month'];
        $hour = (int) $match['hour'];
        $minute = ($match['minute'] ?? '') === '' ? null : (int) $match['minute'];

        if ($day < 1 || $day > 31 || $month < 1 || $month > 12 || $hour > 23 || ($minute !== null && $minute > 59)) {
            return null;
        }

        $weekday = Str::lower($match['weekday']);

        return [
            'prefix' => ($match['prefix'] ?? '') === '' ? null : Str::lower($match['prefix']),
            'code' => Str::lower($match['code']),
            'weekday' => $weekday === 'cn' ? 7 : (int) substr($weekday, 1) - 1,
            'day' => $day,
            'month' => $month,
            'hour' => $hour,
            'minute' => $minute,
            'slide' => ($match['slide'] ?? '') === '' ? null : (int) $match['slide'],
        ];
    }
}
