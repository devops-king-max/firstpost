<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use App\Dto\ContentPlan\ParsedContentPlan;
use App\Dto\ContentPlan\PlannedPost;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Normalizer;

/**
 * Reads the CSV of a content plan tab: a title row carrying the plan's date
 * range (the only place the year appears), a legend, then a header row found
 * by its column names, post rows keyed P01, P02… and week separator rows with
 * a blank ID.
 */
class ContentPlanSheet
{
    /**
     * Sheet column name => brief key.
     */
    public const array COLUMNS = [
        'ID' => 'row_key',
        'Ngày đăng' => 'publish_cell',
        'Trụ cột' => 'pillar',
        'Trạng thái' => 'status',
        'Angle' => 'angle',
        'Tiêu đề / Hook' => 'hook',
        'Gợi ý chữ trên ảnh' => 'image_text',
        'Ý chính caption' => 'caption_points',
        'CTA' => 'cta',
        'Vì sao đăng lúc này' => 'why_now',
        'Lưu ý / cần xác nhận' => 'notes',
        'Link bài đăng' => 'post_link',
    ];

    /**
     * The columns a header row must have to be taken as the header.
     */
    private const array REQUIRED_KEYS = ['row_key', 'publish_cell', 'status', 'hook'];

    /**
     * "07/12/2026 – 28/02/2027" in the title row.
     */
    private const string RANGE_PATTERN = '~(\d{1,2})/(\d{1,2})/(\d{4})\s*[–—-]\s*(\d{1,2})/(\d{1,2})/(\d{4})~u';

    /**
     * "T3 08/12 · 20h", "CN 13/12 · 10h", "T7 12/12 · 8h30".
     */
    private const string PUBLISH_PATTERN = '~^\s*(?<weekday>T[2-7]|CN)?\s*(?<day>\d{1,2})/(?<month>\d{1,2})(?:/(?<year>\d{4}))?\s*[·,\-]?\s*(?<hour>\d{1,2})\s*[h:]\s*(?<minute>\d{2})?~iu';

    /**
     * @param  list<string>  $importStatuses
     */
    public static function parse(string $csv, string $timezone, CarbonImmutable $now, array $importStatuses): ParsedContentPlan
    {
        $rows = self::rows($csv);
        $headerIndex = self::headerIndex($rows);

        if ($headerIndex === null) {
            throw new InvalidContentPlanException('No header row with the columns ID, Ngày đăng, Trạng thái and Tiêu đề / Hook was found.');
        }

        $columns = self::columnMap($rows[$headerIndex]);
        $rangeStart = self::rangeStart(array_slice($rows, 0, $headerIndex));
        $statuses = array_map(self::normalize(...), $importStatuses);

        $posts = [];
        $skipped = [];
        $seen = [];

        foreach (array_slice($rows, $headerIndex + 1) as $row) {
            $brief = self::brief($row, $columns);
            $rowKey = $brief['row_key'];

            if (blank($rowKey)) {
                continue;
            }

            if (isset($seen[$rowKey])) {
                $skipped[] = ['row_key' => $rowKey, 'reason' => 'duplicate ID'];

                continue;
            }

            $seen[$rowKey] = true;

            if (! in_array($brief['status'], $statuses, true)) {
                $skipped[] = ['row_key' => $rowKey, 'reason' => "status: {$brief['status']}"];

                continue;
            }

            $publishAt = self::publishAt($rowKey, $brief['publish_cell'], $rangeStart, $timezone, $now);

            if ($publishAt === null) {
                $skipped[] = ['row_key' => $rowKey, 'reason' => "unreadable date: {$brief['publish_cell']}"];

                continue;
            }

            $posts[] = new PlannedPost($rowKey, $publishAt, Arr::except($brief, 'row_key'));
        }

        return new ParsedContentPlan($posts, $skipped);
    }

    /**
     * Every CSV record as a list of strings; a quoted cell may hold line breaks.
     *
     * @return list<list<string>>
     */
    private static function rows(string $csv): array
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, Str::chopStart($csv, "\u{FEFF}"));
        rewind($stream);

        $rows = [];

        while (($record = fgetcsv($stream, escape: '')) !== false) {
            $rows[] = array_map(fn (mixed $cell): string => (string) $cell, $record);
        }

        fclose($stream);

        return $rows;
    }

    /**
     * @param  list<list<string>>  $rows
     */
    private static function headerIndex(array $rows): ?int
    {
        foreach ($rows as $index => $row) {
            $keys = array_values(self::columnMap($row));

            if (array_diff(self::REQUIRED_KEYS, $keys) === []) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Brief key => column index, for the cells of a row that name a known column.
     *
     * @param  list<string>  $row
     * @return array<int, string>
     */
    private static function columnMap(array $row): array
    {
        $known = collect(self::COLUMNS)->mapWithKeys(fn (string $key, string $name): array => [self::normalize($name) => $key]);
        $map = [];

        foreach ($row as $index => $cell) {
            $key = $known->get(self::normalize($cell));

            if ($key !== null && ! in_array($key, $map, true)) {
                $map[$index] = $key;
            }
        }

        return $map;
    }

    /**
     * @param  list<string>  $row
     * @param  array<int, string>  $columns
     * @return array<string, string>
     */
    private static function brief(array $row, array $columns): array
    {
        $brief = array_fill_keys(array_values(self::COLUMNS), '');

        foreach ($columns as $index => $key) {
            $brief[$key] = Str::trim($row[$index] ?? '');
        }

        $brief['status'] = self::normalize($brief['status']);

        return $brief;
    }

    /**
     * The first day of the plan's range, from the rows above the header.
     *
     * @param  list<list<string>>  $rows
     */
    private static function rangeStart(array $rows): ?CarbonImmutable
    {
        foreach (Arr::flatten($rows) as $cell) {
            if (preg_match(self::RANGE_PATTERN, $cell, $match) !== 1) {
                continue;
            }

            if (! checkdate((int) $match[2], (int) $match[1], (int) $match[3])) {
                continue;
            }

            return CarbonImmutable::create((int) $match[3], (int) $match[2], (int) $match[1]);
        }

        return null;
    }

    private static function publishAt(string $rowKey, string $cell, ?CarbonImmutable $rangeStart, string $timezone, CarbonImmutable $now): ?CarbonImmutable
    {
        if (preg_match(self::PUBLISH_PATTERN, $cell, $match) !== 1) {
            return null;
        }

        $day = (int) $match['day'];
        $month = (int) $match['month'];
        $hour = (int) $match['hour'];
        $minute = (int) ($match['minute'] ?? 0);

        if ($hour > 23 || $minute > 59) {
            return null;
        }

        $year = self::year($match, $day, $month, $hour, $minute, $rangeStart, $timezone, $now);

        if (! checkdate($month, $day, $year)) {
            return null;
        }

        $local = CarbonImmutable::create($year, $month, $day, $hour, $minute, 0, $timezone);

        self::warnOnWeekdayMismatch($rowKey, $cell, (string) ($match['weekday'] ?? ''), $local);

        return $local->utc();
    }

    /**
     * An explicit year wins; else the range's start year, rolled to the next
     * year for a month before the range starts (a December–February plan);
     * else the nearest occurrence that has not passed yet.
     *
     * @param  array<string, string>  $match
     */
    private static function year(array $match, int $day, int $month, int $hour, int $minute, ?CarbonImmutable $rangeStart, string $timezone, CarbonImmutable $now): int
    {
        if (filled($match['year'] ?? null)) {
            return (int) $match['year'];
        }

        if ($rangeStart !== null) {
            return self::yearInRange($month, $rangeStart);
        }

        return self::nextOccurrenceYear($day, $month, $hour, $minute, $timezone, $now);
    }

    private static function yearInRange(int $month, CarbonImmutable $rangeStart): int
    {
        if ($month < $rangeStart->month) {
            return $rangeStart->year + 1;
        }

        return $rangeStart->year;
    }

    private static function nextOccurrenceYear(int $day, int $month, int $hour, int $minute, string $timezone, CarbonImmutable $now): int
    {
        $year = $now->setTimezone($timezone)->year;

        if (! checkdate($month, $day, $year)) {
            return $year + 1;
        }

        $candidate = CarbonImmutable::create($year, $month, $day, $hour, $minute, 0, $timezone);

        if ($candidate->lessThan($now)) {
            return $year + 1;
        }

        return $year;
    }

    /**
     * The weekday is only a check on the date: a mismatch is logged, never refused.
     */
    private static function warnOnWeekdayMismatch(string $rowKey, string $cell, string $weekday, CarbonImmutable $local): void
    {
        if (blank($weekday)) {
            return;
        }

        $expected = self::dayOfWeek($weekday);

        if ($expected === $local->dayOfWeek) {
            return;
        }

        Log::warning('Content plan row weekday does not match its date.', [
            'row_key' => $rowKey,
            'cell' => $cell,
            'date' => $local->toDateString(),
        ]);
    }

    /**
     * Carbon's day of week (0 = Sunday) for a Vietnamese weekday: T2 is Monday, CN is Sunday.
     */
    private static function dayOfWeek(string $weekday): int
    {
        $weekday = Str::upper($weekday);

        if ($weekday === 'CN') {
            return 0;
        }

        return (int) Str::after($weekday, 'T') - 1;
    }

    /**
     * NFC, single spaces, trimmed: the sheet may store Vietnamese diacritics decomposed.
     */
    private static function normalize(string $value): string
    {
        $composed = Normalizer::normalize($value, Normalizer::FORM_C);

        if ($composed === false) {
            $composed = $value;
        }

        return Str::squish($composed);
    }
}
