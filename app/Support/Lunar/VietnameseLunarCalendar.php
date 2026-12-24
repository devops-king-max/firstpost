<?php

declare(strict_types=1);

namespace App\Support\Lunar;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use InvalidArgumentException;

/**
 * The Vietnamese lunisolar calendar, computed from the astronomy instead of from tables.
 *
 * Calendar rules: days are civil days of UTC+7; a month starts on the day of the new moon;
 * month 11 holds the winter solstice; when 13 months lie between two month-11 starts, the first
 * one without a major solar term (the sun crossing a multiple of 30 degrees) is a leap month
 * and repeats the number before it.
 *
 * Limit: a new moon within a few seconds of local midnight can land on either day.
 *
 * Checked range: the month starts were compared for FIRST_CHECKED_YEAR to LAST_CHECKED_YEAR only.
 * The class computes other years without failing; whoever shows dates decides whether to use them.
 *
 * Published formulas used:
 * - instant of the new moon: Jean Meeus, "Astronomical Algorithms" (2nd ed.), chapter 49
 *   (mean phase, periodic terms and the fourteen planetary terms). It is good to some seconds,
 *   so a new moon that close to local midnight can be dated a day off: in July 1967 it gives
 *   23:59:58 on the 7th, where the reference calendar starts the month on the 8th;
 * - apparent longitude of the sun: the same book, chapter 25, the lower accuracy method
 *   (about 0.01 degree, so a solar term within some 15 minutes of local midnight could be
 *   placed on the wrong side of it);
 * - difference between Terrestrial Time and Universal Time (delta T): the polynomials of
 *   Espenak and Meeus published by NASA with the "Five Millennium Canon of Solar Eclipses".
 *
 * Days are handled as Julian day numbers, one integer per civil date.
 */
class VietnameseLunarCalendar
{
    public const int FIRST_CHECKED_YEAR = 1950;

    public const int LAST_CHECKED_YEAR = 2070;

    private const float UTC_OFFSET_DAYS = 7 / 24;

    private const int UNIX_EPOCH_DAY = 2440588;

    private const float FIRST_NEW_MOON = 2451550.09766;

    private const float SYNODIC_MONTH = 29.530588861;

    /**
     * Periodic terms of the new moon, as [days, power of E, multiple of M, of M', of F, of the node].
     *
     * @var list<array{float, int, int, int, int, int}>
     */
    private const array NEW_MOON_TERMS = [
        [-0.40720, 0, 0, 1, 0, 0],
        [0.17241, 1, 1, 0, 0, 0],
        [0.01608, 0, 0, 2, 0, 0],
        [0.01039, 0, 0, 0, 2, 0],
        [0.00739, 1, -1, 1, 0, 0],
        [-0.00514, 1, 1, 1, 0, 0],
        [0.00208, 2, 2, 0, 0, 0],
        [-0.00111, 0, 0, 1, -2, 0],
        [-0.00057, 0, 0, 1, 2, 0],
        [0.00056, 1, 1, 2, 0, 0],
        [-0.00042, 0, 0, 3, 0, 0],
        [0.00042, 1, 1, 0, 2, 0],
        [0.00038, 1, 1, 0, -2, 0],
        [-0.00024, 1, -1, 2, 0, 0],
        [-0.00017, 0, 0, 0, 0, 1],
        [-0.00007, 0, 2, 1, 0, 0],
        [0.00004, 0, 0, 2, -2, 0],
        [0.00004, 0, 3, 0, 0, 0],
        [0.00003, 0, 1, 1, -2, 0],
        [0.00003, 0, 0, 2, 2, 0],
        [-0.00003, 0, 1, 1, 2, 0],
        [0.00003, 0, -1, 1, 2, 0],
        [-0.00002, 0, -1, 1, -2, 0],
        [-0.00002, 0, 1, 3, 0, 0],
        [0.00002, 0, 0, 4, 0, 0],
    ];

    /**
     * Planetary terms of the new moon, as [days, angle at lunation 0, degrees per lunation].
     * The first angle also has a term in T squared.
     *
     * @var list<array{float, float, float}>
     */
    private const array PLANETARY_TERMS = [
        [0.000325, 299.77, 0.107408],
        [0.000165, 251.88, 0.016321],
        [0.000164, 251.83, 26.651886],
        [0.000126, 349.42, 36.412478],
        [0.000110, 84.66, 18.206239],
        [0.000062, 141.74, 53.303771],
        [0.000060, 207.14, 2.453732],
        [0.000056, 154.84, 7.306860],
        [0.000047, 34.52, 27.261239],
        [0.000042, 207.19, 0.121824],
        [0.000040, 291.34, 1.844379],
        [0.000037, 161.72, 24.198154],
        [0.000035, 239.56, 25.513099],
        [0.000023, 331.55, 3.592518],
    ];

    /** @var array<int, list<array{start: int, month: int, year: int, leap: bool}>> */
    private static array $cycles = [];

    /**
     * The solar day, at UTC midnight, of a lunar date. Day 30 of a 29-day month is the first
     * day of the next one.
     *
     * @throws InvalidArgumentException when the lunar year has no such month
     */
    public static function toSolar(int $day, int $month, int $year, bool $leap = false): CarbonImmutable
    {
        // months 11 and 12 open the cycle of their own year, months 1 to 10 close the one before
        $cycleYear = $year - 1;

        if ($month >= 11) {
            $cycleYear = $year;
        }

        foreach (self::cycle($cycleYear) as $lunarMonth) {
            if ($lunarMonth['month'] !== $month || $lunarMonth['leap'] !== $leap) {
                continue;
            }

            $dayNumber = $lunarMonth['start'] + $day - 1;

            return CarbonImmutable::createFromTimestamp(($dayNumber - self::UNIX_EPOCH_DAY) * 86400, 'UTC');
        }

        $kind = 'month';

        if ($leap) {
            $kind = 'leap month';
        }

        throw new InvalidArgumentException("Lunar year {$year} has no {$kind} {$month}.");
    }

    /**
     * The lunar date of the calendar date written on $date, whatever its time zone.
     *
     * @return array{day: int, month: int, year: int, leap: bool}
     */
    public static function fromSolar(CarbonInterface $date): array
    {
        $midnight = CarbonImmutable::create($date->year, $date->month, $date->day, 0, 0, 0, 'UTC');
        $dayNumber = intdiv($midnight->getTimestamp(), 86400) + self::UNIX_EPOCH_DAY;
        $cycleYear = $date->year;

        if ($dayNumber < self::cycle($cycleYear)[0]['start']) {
            $cycleYear--;
        }

        $months = self::cycle($cycleYear);
        $current = $months[0];

        foreach ($months as $lunarMonth) {
            if ($lunarMonth['start'] > $dayNumber) {
                break;
            }

            $current = $lunarMonth;
        }

        return [
            'day' => $dayNumber - $current['start'] + 1,
            'month' => $current['month'],
            'year' => $current['year'],
            'leap' => $current['leap'],
        ];
    }

    /**
     * The months from month 11 of a year up to, not including, the next month 11.
     *
     * @return list<array{start: int, month: int, year: int, leap: bool}>
     */
    private static function cycle(int $year): array
    {
        if (isset(self::$cycles[$year])) {
            return self::$cycles[$year];
        }

        $first = self::monthElevenLunation($year);
        $count = self::monthElevenLunation($year + 1) - $first;
        $leapIndex = self::leapIndex($first, $count);
        $months = [];
        $number = 11;
        $lunarYear = $year;

        for ($index = 0; $index < $count; $index++) {
            $leap = $index === $leapIndex;

            if ($index > 0 && ! $leap) {
                $number = $number % 12 + 1;
            }

            if ($number === 1) {
                $lunarYear = $year + 1;
            }

            $months[] = [
                'start' => self::newMoonDay($first + $index),
                'month' => $number,
                'year' => $lunarYear,
                'leap' => $leap,
            ];
        }

        return self::$cycles[$year] = $months;
    }

    /**
     * Position of the leap month in a cycle of $count months, null when there is none.
     */
    private static function leapIndex(int $first, int $count): ?int
    {
        if ($count !== 13) {
            return null;
        }

        // month 11 itself always holds the solstice
        for ($index = 1; $index < $count; $index++) {
            $sector = self::solarSector(self::newMoonDay($first + $index));
            $nextSector = self::solarSector(self::newMoonDay($first + $index + 1));

            if ($sector === $nextSector) {
                return $index;
            }
        }

        return null;
    }

    /**
     * The lunation of month 11 of a year: the last one that starts no later than the day of
     * the winter solstice.
     */
    private static function monthElevenLunation(int $year): int
    {
        $lastDay = intdiv(CarbonImmutable::create($year, 12, 31, 0, 0, 0, 'UTC')->getTimestamp(), 86400) + self::UNIX_EPOCH_DAY;
        $lunation = (int) floor(($lastDay - self::FIRST_NEW_MOON) / self::SYNODIC_MONTH) + 1;

        while (self::newMoonDay($lunation) > $lastDay) {
            $lunation--;
        }

        // the sun is already past 270 degrees when this month begins: the solstice came before it
        if (self::sunLongitudeAtStartOf(self::newMoonDay($lunation)) >= 270) {
            $lunation--;
        }

        return $lunation;
    }

    /**
     * The civil day (UTC+7) of a new moon, counted from the first one of the year 2000.
     */
    private static function newMoonDay(int $lunation): int
    {
        $instant = self::newMoon($lunation);
        $universal = $instant - self::deltaT($instant) / 86400;

        return (int) floor($universal + 0.5 + self::UTC_OFFSET_DAYS);
    }

    /**
     * The instant of a new moon as a Julian day in Terrestrial Time.
     */
    private static function newMoon(int $lunation): float
    {
        $t = $lunation / 1236.85;
        $eccentricity = 1 - 0.002516 * $t - 0.0000074 * $t ** 2;
        $sunAnomaly = 2.5534 + 29.10535670 * $lunation - 0.0000014 * $t ** 2 - 0.00000011 * $t ** 3;
        $moonAnomaly = 201.5643 + 385.81693528 * $lunation + 0.0107582 * $t ** 2 + 0.00001238 * $t ** 3 - 0.000000058 * $t ** 4;
        $latitudeArgument = 160.7108 + 390.67050284 * $lunation - 0.0016118 * $t ** 2 - 0.00000227 * $t ** 3 + 0.000000011 * $t ** 4;
        $node = 124.7746 - 1.56375588 * $lunation + 0.0020672 * $t ** 2 + 0.00000215 * $t ** 3;

        $instant = self::FIRST_NEW_MOON + self::SYNODIC_MONTH * $lunation
            + 0.00015437 * $t ** 2 - 0.000000150 * $t ** 3 + 0.00000000073 * $t ** 4;

        foreach (self::NEW_MOON_TERMS as [$days, $power, $sun, $moon, $latitude, $nodes]) {
            $angle = $sun * $sunAnomaly + $moon * $moonAnomaly + $latitude * $latitudeArgument + $nodes * $node;
            $instant += $days * $eccentricity ** $power * sin(deg2rad($angle));
        }

        foreach (self::PLANETARY_TERMS as $index => [$days, $angle, $rate]) {
            $argument = $angle + $rate * $lunation;

            if ($index === 0) {
                $argument -= 0.009173 * $t ** 2;
            }

            $instant += $days * sin(deg2rad($argument));
        }

        return $instant;
    }

    /**
     * Which twelfth of its path the sun is in when a civil day begins.
     */
    private static function solarSector(int $dayNumber): int
    {
        return (int) floor(self::sunLongitudeAtStartOf($dayNumber) / 30);
    }

    /**
     * The sun's apparent longitude, 0 to 360 degrees, at the local midnight opening a civil day.
     */
    private static function sunLongitudeAtStartOf(int $dayNumber): float
    {
        $universal = $dayNumber - 0.5 - self::UTC_OFFSET_DAYS;
        $instant = $universal + self::deltaT($universal) / 86400;
        $t = ($instant - 2451545) / 36525;
        $meanLongitude = 280.46646 + 36000.76983 * $t + 0.0003032 * $t ** 2;
        $anomaly = deg2rad(357.52911 + 35999.05029 * $t - 0.0001537 * $t ** 2);
        $center = (1.914602 - 0.004817 * $t - 0.000014 * $t ** 2) * sin($anomaly)
            + (0.019993 - 0.000101 * $t) * sin(2 * $anomaly)
            + 0.000289 * sin(3 * $anomaly);
        $node = deg2rad(125.04 - 1934.136 * $t);
        $longitude = fmod($meanLongitude + $center - 0.00569 - 0.00478 * sin($node), 360);

        if ($longitude < 0) {
            return $longitude + 360;
        }

        return $longitude;
    }

    /**
     * Terrestrial Time minus Universal Time, in seconds.
     */
    private static function deltaT(float $julianDay): float
    {
        $year = 2000 + ($julianDay - 2451545) / 365.25;

        if ($year < 1900 || $year >= 2150) {
            return -20 + 32 * (($year - 1820) / 100) ** 2;
        }

        if ($year < 1920) {
            $t = $year - 1900;

            return -2.79 + 1.494119 * $t - 0.0598939 * $t ** 2 + 0.0061966 * $t ** 3 - 0.000197 * $t ** 4;
        }

        if ($year < 1941) {
            $t = $year - 1920;

            return 21.20 + 0.84493 * $t - 0.076100 * $t ** 2 + 0.0020936 * $t ** 3;
        }

        if ($year < 1961) {
            $t = $year - 1950;

            return 29.07 + 0.407 * $t - $t ** 2 / 233 + $t ** 3 / 2547;
        }

        if ($year < 1986) {
            $t = $year - 1975;

            return 45.45 + 1.067 * $t - $t ** 2 / 260 - $t ** 3 / 718;
        }

        if ($year < 2005) {
            $t = $year - 2000;

            return 63.86 + 0.3345 * $t - 0.060374 * $t ** 2 + 0.0017275 * $t ** 3 + 0.000651814 * $t ** 4 + 0.00002373599 * $t ** 5;
        }

        if ($year < 2050) {
            $t = $year - 2000;

            return 62.92 + 0.32217 * $t + 0.005589 * $t ** 2;
        }

        return -20 + 32 * (($year - 1820) / 100) ** 2 - 0.5628 * (2150 - $year);
    }
}
