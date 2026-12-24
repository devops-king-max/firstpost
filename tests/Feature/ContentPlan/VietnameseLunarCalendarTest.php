<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Occasion\ListBuiltInOccasions;
use App\Support\Lunar\VietnameseLunarCalendar;
use Carbon\CarbonImmutable;

/*
| REFERENCE DATA, not clock-dependent test dates: published Vietnamese holiday dates, so the
| literal dates are intended. All sources read on 2026-12-24.
|  - Tết Nguyên Đán: https://vi.wikipedia.org/wiki/T%E1%BA%BFt_Nguy%C3%AAn_%C4%90%C3%A1n (table of years)
|  - Giỗ Tổ Hùng Vương and Tết Trung Thu: https://www.xemlicham.com/am-lich/nam/<year>
|  - leap months: the same xemlicham.com year pages ("nhuận")
*/
const LUNAR_NEW_YEAR = [
    1985 => '1985-01-21', 2007 => '2007-02-17',
    2015 => '2015-02-19', 2016 => '2016-02-08', 2017 => '2017-01-28', 2018 => '2018-02-16',
    2019 => '2019-02-05', 2020 => '2020-01-25', 2021 => '2021-02-12', 2022 => '2022-02-01',
    2023 => '2023-01-22', 2024 => '2024-02-10', 2025 => '2025-01-29', 2026 => '2026-02-17',
    2027 => '2027-02-06', 2028 => '2028-01-26', 2029 => '2029-02-13', 2030 => '2030-02-02',
];

/** year => [Giỗ Tổ (10/3), Trung thu (15/8)] */
const LUNAR_FESTIVALS = [
    2019 => ['2019-04-14', '2019-09-13'], 2020 => ['2020-04-02', '2020-10-01'],
    2021 => ['2021-04-21', '2021-09-21'], 2022 => ['2022-04-10', '2022-09-10'],
    2023 => ['2023-04-29', '2023-09-29'], 2024 => ['2024-04-18', '2024-09-17'],
    2025 => ['2025-04-07', '2025-10-06'], 2026 => ['2026-04-26', '2026-09-25'],
    2027 => ['2027-04-16', '2027-09-15'], 2028 => ['2028-04-04', '2028-10-03'],
];

const LEAP_MONTHS = [2020 => 4, 2023 => 2, 2025 => 6];

/**
 * The one month start of the fixture that cannot be decided: the computed new moon is 1967-07-07
 * 16:59:58 UTC, two seconds before midnight UTC+7, below the accuracy of the new-moon series.
 * The fixture says the 8th, the class gets the 7th.
 */
const UNDECIDABLE_MONTH_START = '1967-07-08';

test('Tết falls on the published date', function (int $year) {
    expect(VietnameseLunarCalendar::toSolar(1, 1, $year)->toDateString())->toBe(LUNAR_NEW_YEAR[$year]);
})->with(array_keys(LUNAR_NEW_YEAR));

test('Giỗ Tổ and Trung thu fall on the published dates', function (int $year) {
    expect([
        VietnameseLunarCalendar::toSolar(10, 3, $year)->toDateString(),
        VietnameseLunarCalendar::toSolar(15, 8, $year)->toDateString(),
    ])->toBe(LUNAR_FESTIVALS[$year]);
})->with(array_keys(LUNAR_FESTIVALS));

test('a leap month follows its regular twin, and a plain date means the regular one', function (int $year) {
    $month = LEAP_MONTHS[$year];
    $regular = VietnameseLunarCalendar::toSolar(1, $month, $year);
    $leap = VietnameseLunarCalendar::toSolar(1, $month, $year, leap: true);

    expect($regular->diffInDays($leap))->toBeGreaterThanOrEqual(29)->toBeLessThanOrEqual(30)
        ->and(VietnameseLunarCalendar::fromSolar($regular))->toBe(['day' => 1, 'month' => $month, 'year' => $year, 'leap' => false])
        ->and(VietnameseLunarCalendar::fromSolar($leap))->toBe(['day' => 1, 'month' => $month, 'year' => $year, 'leap' => true]);
})->with(array_keys(LEAP_MONTHS));

test('asking for a leap month the year does not have is refused', function () {
    VietnameseLunarCalendar::toSolar(1, 3, 2023, leap: true);
})->throws(InvalidArgumentException::class);

test('every lunar month has 29 or 30 days over 30 years', function () {
    $day = CarbonImmutable::now('UTC')->startOfDay()->subYears(10);
    $end = $day->addYears(30);
    $lengths = [];
    $previous = null;
    $length = 0;

    for (; $day->lte($end); $day = $day->addDay()) {
        if (VietnameseLunarCalendar::fromSolar($day)['day'] === 1) {
            if ($previous !== null) {
                $lengths[$length] = true;
            }

            $previous = $day;
            $length = 0;
        }

        $length++;
    }

    expect(array_keys($lengths))->toEqualCanonicalizing([29, 30]);
});

test('solar to lunar and back returns the same day, for two years and a leap year', function () {
    $thisYear = CarbonImmutable::now('UTC')->startOfYear();
    $leapYear = CarbonImmutable::create(array_key_last(LEAP_MONTHS), 1, 1, 0, 0, 0, 'UTC');
    $wrong = [];

    foreach ([[$thisYear, $thisYear->addYears(2)], [$leapYear, $leapYear->addYear()]] as [$day, $end]) {
        for (; $day->lt($end); $day = $day->addDay()) {
            $lunar = VietnameseLunarCalendar::fromSolar($day);
            $back = VietnameseLunarCalendar::toSolar($lunar['day'], $lunar['month'], $lunar['year'], $lunar['leap']);

            if (! $back->isSameDay($day)) {
                $wrong[] = $day->toDateString();
            }
        }
    }

    expect($wrong)->toBe([]);
});

/*
| Where tests/fixtures/vietnamese-lunar-months.json comes from: the coordinator produced it on
| 2026-12-24 by running the first converter of this work, since removed (a port licensed for
| non-commercial use, never committed), once over 1950-2070 and recording only the solar date on
| which each lunar month starts. The rows are calendar dates, not code, and the present class was
| written without that source.
*/
test('every lunar month start from 1950 to 2070 matches the reference data', function () {
    $rows = json_decode(file_get_contents(base_path('tests/fixtures/vietnamese-lunar-months.json')), true, flags: JSON_THROW_ON_ERROR);
    $wrong = [];

    foreach ($rows as [$date, $month, $year, $leap]) {
        $expected = ['day' => 1, 'month' => $month, 'year' => $year, 'leap' => $leap];
        $lunar = VietnameseLunarCalendar::fromSolar(CarbonImmutable::parse($date, 'UTC'));

        try {
            $solar = VietnameseLunarCalendar::toSolar(1, $month, $year, $leap)->toDateString();
        } catch (InvalidArgumentException $exception) {
            $solar = $exception->getMessage();
        }

        if ($lunar !== $expected || $solar !== $date) {
            $wrong[$date] = ['expected' => $expected, 'fromSolar' => $lunar, 'toSolar' => $solar];
        }
    }

    expect($rows)->toHaveCount(1496)
        ->and(array_keys($wrong))->toBe([UNDECIDABLE_MONTH_START]);
});

function builtInDates(int $year): array
{
    return ListBuiltInOccasions::forYear($year, 'vi')
        ->mapWithKeys(fn (array $occasion): array => [$occasion['key'] => $occasion['date']->toDateString()])
        ->all();
}

test('the lunar occasions of a solar year are resolved from both lunar years', function () {
    $year = CarbonImmutable::now('UTC')->year + 1;
    $newYear = VietnameseLunarCalendar::toSolar(1, 1, $year);

    expect(builtInDates($year))->toMatchArray([
        'lunar_new_year' => $newYear->toDateString(),
        // Tất niên and Ông Công Ông Táo belong to the lunar year before
        'lunar_new_year_eve' => $newYear->subDay()->toDateString(),
        'kitchen_gods' => VietnameseLunarCalendar::toSolar(23, 12, $year - 1)->toDateString(),
        'first_full_moon' => VietnameseLunarCalendar::toSolar(15, 1, $year)->toDateString(),
        'hung_kings' => VietnameseLunarCalendar::toSolar(10, 3, $year)->toDateString(),
        'buddha_birthday' => VietnameseLunarCalendar::toSolar(15, 4, $year)->toDateString(),
        'doan_ngo' => VietnameseLunarCalendar::toSolar(5, 5, $year)->toDateString(),
        'vu_lan' => VietnameseLunarCalendar::toSolar(15, 7, $year)->toDateString(),
        'mid_autumn' => VietnameseLunarCalendar::toSolar(15, 8, $year)->toDateString(),
    ]);
});

test('a month lists its lunar occasions', function () {
    $year = CarbonImmutable::now('UTC')->year + 1;
    $newYear = VietnameseLunarCalendar::toSolar(1, 1, $year);

    $keys = ListBuiltInOccasions::forMonth($newYear, 'vi')->pluck('key');

    expect($keys)->toContain('lunar_new_year');
    expect(ListBuiltInOccasions::forMonth($newYear->addMonths(5), 'vi')->pluck('key'))->not->toContain('lunar_new_year');
});

test('outside the checked years a month lists the solar built-ins and no lunar one', function (int $year) {
    $keys = ListBuiltInOccasions::forMonth(CarbonImmutable::create($year, 1, 1), 'vi')->pluck('key')->all();

    expect($keys)->toBe(['new_year']);
})->with([
    'before' => VietnameseLunarCalendar::FIRST_CHECKED_YEAR - 1,
    'after' => VietnameseLunarCalendar::LAST_CHECKED_YEAR + 1,
]);
