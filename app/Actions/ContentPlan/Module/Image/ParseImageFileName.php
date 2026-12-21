<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use Illuminate\Support\Str;

/**
 * Reads the name the team gives a design image: "LX-P17_T4-03-02_19h.png" is brand prefix LX, post P17,
 * a Wednesday (T4), 3 February, 19:00. T2..T7 are Monday to Saturday and CN is Sunday; the hour may carry minutes
 * ("19h30") and a carousel slide may follow ("_slide-2"). Case and the separators (- _ space) do not matter.
 *
 * `resources/js/lib/imageFileName.ts` mirrors it to warn before an upload; `ImageFileNameParityTest` keeps the two equal.
 */
class ParseImageFileName
{
    /** The days each month can have; February keeps its 29th because a name carries no year. */
    private const array DAYS_IN_MONTH = [1 => 31, 2 => 29, 3 => 31, 4 => 30, 5 => 31, 6 => 30, 7 => 31, 8 => 31, 9 => 30, 10 => 31, 11 => 30, 12 => 31];

    private const string PATTERN = '/^\s*(?:(?<prefix>[a-z]+)[-_\s]+)?(?<code>[a-z]+\d+)[-_\s]+(?<weekday>t[2-7]|cn)[-_\s]+(?<day>\d{1,2})[-_.](?<month>\d{1,2})[-_\s]+(?<hour>\d{1,2})h(?<minute>\d{2})?(?!\d)(?:[-_\s]*(?:slide|s)[-_\s]*(?<slide>\d+))?/i';

    /** The same name with any weekday word, to tell a wrong weekday from a name that is not in the format at all. */
    private const string WEEKDAY_PATTERN = '/^\s*(?:(?<prefix>[a-z]+)[-_\s]+)?(?<code>[a-z]+\d+)[-_\s]+(?<weekday>[a-z]+\d*)[-_\s]+\d{1,2}[-_.]\d{1,2}[-_\s]+\d{1,2}h(?<minute>\d{2})?(?!\d)/i';

    /**
     * @return array{prefix: string|null, code: string, weekday: int, day: int, month: int, hour: int, minute: int|null, slide: int|null}|null
     *                                                                                                                                         weekday is ISO (1 Monday … 7 Sunday); null when the name is not in the format
     */
    public static function parse(string $name): ?array
    {
        $base = self::baseName($name);

        if (self::failureOf($base) !== null) {
            return null;
        }

        preg_match(self::PATTERN, $base, $match);

        $minute = ($match['minute'] ?? '') === '' ? null : (int) $match['minute'];
        $weekday = Str::lower($match['weekday']);

        return [
            'prefix' => ($match['prefix'] ?? '') === '' ? null : Str::lower($match['prefix']),
            'code' => Str::lower($match['code']),
            'weekday' => $weekday === 'cn' ? 7 : (int) substr($weekday, 1) - 1,
            'day' => (int) $match['day'],
            'month' => (int) $match['month'],
            'hour' => (int) $match['hour'],
            'minute' => $minute,
            'slide' => ($match['slide'] ?? '') === '' ? null : (int) $match['slide'],
        ];
    }

    /**
     * Why a name does not parse: `format` (not the naming at all), `weekday` (the weekday word is not T2..T7 or CN),
     * `date` (a day and month that do not exist, like 31-02), `hour` or `minute` (out of range); null when it parses.
     */
    public static function failure(string $name): ?string
    {
        return self::failureOf(self::baseName($name));
    }

    private static function baseName(string $name): string
    {
        return Str::ascii(pathinfo(str_replace('\\', '/', $name), PATHINFO_FILENAME));
    }

    private static function failureOf(string $base): ?string
    {
        if (preg_match(self::PATTERN, $base, $match) !== 1) {
            return preg_match(self::WEEKDAY_PATTERN, $base) === 1 ? 'weekday' : 'format';
        }

        $day = (int) $match['day'];
        $month = (int) $match['month'];

        if ($month < 1 || $month > 12 || $day < 1 || $day > self::DAYS_IN_MONTH[$month]) {
            return 'date';
        }

        if ((int) $match['hour'] > 23) {
            return 'hour';
        }

        if (($match['minute'] ?? '') !== '' && (int) $match['minute'] > 59) {
            return 'minute';
        }

        return null;
    }
}
