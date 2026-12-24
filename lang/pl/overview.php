<?php

declare(strict_types=1);

return [
    'nav' => 'Przegląd',
    'title' => 'Przegląd',
    'actions' => [
        'title' => 'Wymaga uwagi',
        'empty' => 'Nic nie wymaga uwagi. Wszystko w porządku.',
        'ask_admin' => 'Poproś admina workspace\'u o ponowne połączenie.',
        'approvals_decide' => ':count post lub pomysł czeka na Twoją akceptację|:count posty i pomysły czekają na Twoją akceptację|:count postów i pomysłów czeka na Twoją akceptację',
        'approvals_waiting' => ':count Twój post lub pomysł czeka na akceptację|:count Twoje posty i pomysły czekają na akceptację|:count Twoich postów i pomysłów czeka na akceptację',
        'disconnected_named' => 'Kanał „:name” jest rozłączony, więc jego posty nie zostaną opublikowane.',
        'disconnected' => ':count kanał jest rozłączony, więc jego posty nie zostaną opublikowane.|:count kanały są rozłączone, więc ich posty nie zostaną opublikowane.|:count kanałów jest rozłączonych, więc ich posty nie zostaną opublikowane.',
        'failed' => ':count post nie został opublikowany w ostatnich 7 dniach.|:count posty nie zostały opublikowane w ostatnich 7 dniach.|:count postów nie zostało opublikowanych w ostatnich 7 dniach.',
        'missing_images' => ':count post z najbliższych 7 dni nie ma obrazu.|:count posty z najbliższych 7 dni nie mają obrazu.|:count postów z najbliższych 7 dni nie ma obrazu.',
        'buttons' => [
            'approve' => 'Zatwierdź',
            'view_waiting' => 'Zobacz',
            'view_posts' => 'Zobacz posty',
            'add_images' => 'Dodaj obrazy',
        ],
    ],
    'pages' => [
        'title' => 'Twoje kanały',
        'engagement_hint' => 'Zaangażowanie porównuje ostatnie 28 dni z 28 wcześniejszymi.',
        'empty' => 'Nie połączono jeszcze kanału.',
        'empty_ask_admin' => 'Aby zobaczyć tu kanały, poproś administratora przestrzeni roboczej o połączenie jednego.',
        'today' => 'Dziś :time',
        'connected' => 'Połączony',
        'lost' => 'Rozłączony',
        'columns' => [
            'page' => 'Kanał',
            'connection' => 'Połączenie',
            'week' => 'Ten tydzień',
            'next' => 'Następny post',
            'until' => 'Zaplanowane do',
            'engagement' => 'Zaangażowanie',
        ],
    ],
];
