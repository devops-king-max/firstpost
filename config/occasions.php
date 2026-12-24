<?php

declare(strict_types=1);

/*
| Occasions every content plan knows. `key` names the copy in lang/<locale>/occasions.php
| (builtin.<key>). Without `lunar`, `month` and `day` are solar. With it they are a day of
| the Vietnamese lunar calendar (the regular month, never a leap one), `days_before` counted
| back from it: Tất niên is the last day of month 12, the day before 1/1.
*/

return [
    'builtin' => [
        ['key' => 'new_year', 'month' => 1, 'day' => 1],
        ['key' => 'valentine', 'month' => 2, 'day' => 14],
        ['key' => 'womens_day', 'month' => 3, 'day' => 8],
        ['key' => 'reunification_day', 'month' => 4, 'day' => 30],
        ['key' => 'labour_day', 'month' => 5, 'day' => 1],
        ['key' => 'childrens_day', 'month' => 6, 'day' => 1],
        ['key' => 'national_day', 'month' => 9, 'day' => 2],
        ['key' => 'sale_9_9', 'month' => 9, 'day' => 9],
        ['key' => 'sale_10_10', 'month' => 10, 'day' => 10],
        ['key' => 'vietnamese_womens_day', 'month' => 10, 'day' => 20],
        ['key' => 'sale_11_11', 'month' => 11, 'day' => 11],
        ['key' => 'teachers_day', 'month' => 11, 'day' => 20],
        ['key' => 'sale_12_12', 'month' => 12, 'day' => 12],
        ['key' => 'christmas_eve', 'month' => 12, 'day' => 24],
        ['key' => 'christmas', 'month' => 12, 'day' => 25],
        ['key' => 'lunar_new_year_eve', 'lunar' => true, 'month' => 1, 'day' => 1, 'days_before' => 1],
        ['key' => 'lunar_new_year', 'lunar' => true, 'month' => 1, 'day' => 1],
        ['key' => 'first_full_moon', 'lunar' => true, 'month' => 1, 'day' => 15],
        ['key' => 'hung_kings', 'lunar' => true, 'month' => 3, 'day' => 10],
        ['key' => 'buddha_birthday', 'lunar' => true, 'month' => 4, 'day' => 15],
        ['key' => 'doan_ngo', 'lunar' => true, 'month' => 5, 'day' => 5],
        ['key' => 'vu_lan', 'lunar' => true, 'month' => 7, 'day' => 15],
        ['key' => 'mid_autumn', 'lunar' => true, 'month' => 8, 'day' => 15],
        ['key' => 'kitchen_gods', 'lunar' => true, 'month' => 12, 'day' => 23],
    ],
];
