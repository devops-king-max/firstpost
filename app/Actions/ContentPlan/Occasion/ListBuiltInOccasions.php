<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Occasion;

use App\Support\Lunar\VietnameseLunarCalendar;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The occasions of config/occasions.php on their solar dates, lunar ones converted for the asked time.
 * Lunar ones are left out of years outside the range the converter was checked for.
 */
class ListBuiltInOccasions
{
    /**
     * @param  CarbonImmutable  $month  any day of the month
     * @param  string|null  $locale  language of the names, else the app's
     * @return Collection<int, array{key: string, name: string, date: CarbonImmutable}>
     */
    public static function forMonth(CarbonImmutable $month, ?string $locale = null): Collection
    {
        $start = $month->startOfMonth();

        return collect(config('occasions.builtin'))
            ->flatMap(fn (array $occasion): array => array_map(
                fn (int $day): array => [
                    'key' => data_get($occasion, 'key'),
                    'name' => __('occasions.builtin.'.data_get($occasion, 'key'), locale: $locale),
                    'date' => $start->setDay($day),
                ],
                self::daysIn($occasion, $start),
            ))
            ->values();
    }

    /**
     * @return Collection<int, array{key: string, name: string, date: CarbonImmutable}>
     */
    public static function forYear(int $year, ?string $locale = null): Collection
    {
        return collect(range(1, 12))
            ->flatMap(fn (int $month): Collection => self::forMonth(CarbonImmutable::create($year, $month), $locale))
            ->sortBy('date')
            ->values();
    }

    /**
     * The next occurrence of every occasion, $today included, sorted by date.
     *
     * @return Collection<int, array{key: string, name: string, date: CarbonImmutable}>
     */
    public static function upcoming(CarbonImmutable $today, ?string $locale = null): Collection
    {
        return self::forYear($today->year, $locale)
            ->concat(self::forYear($today->year + 1, $locale))
            ->filter(fn (array $occasion): bool => data_get($occasion, 'date')->toDateString() >= $today->toDateString())
            ->unique('key')
            ->values();
    }

    /**
     * The days of the month the occasion falls on.
     *
     * @param  array<string, mixed>  $occasion
     * @return list<int>
     */
    private static function daysIn(array $occasion, CarbonImmutable $start): array
    {
        if (! data_get($occasion, 'lunar', false)) {
            if (data_get($occasion, 'month') !== $start->month) {
                return [];
            }

            return [data_get($occasion, 'day')];
        }

        if ($start->year < VietnameseLunarCalendar::FIRST_CHECKED_YEAR) {
            return [];
        }

        if ($start->year > VietnameseLunarCalendar::LAST_CHECKED_YEAR) {
            return [];
        }

        $days = [];

        // a solar month can hold dates of the lunar year that began this solar year or the one before
        foreach ([$start->year - 1, $start->year] as $lunarYear) {
            $date = VietnameseLunarCalendar::toSolar(data_get($occasion, 'day'), data_get($occasion, 'month'), $lunarYear)
                ->subDays(data_get($occasion, 'days_before', 0));

            if ($date->year === $start->year && $date->month === $start->month) {
                $days[] = $date->day;
            }
        }

        return $days;
    }
}
