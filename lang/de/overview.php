<?php

declare(strict_types=1);

return [
    'nav' => 'Übersicht',
    'title' => 'Übersicht',
    'actions' => [
        'title' => 'Zu erledigen',
        'empty' => 'Nichts zu erledigen. Alles läuft.',
        'ask_admin' => 'Bitte einen Workspace-Admin, den Kanal neu zu verbinden.',
        'approvals_decide' => ':count Beitrag oder Idee wartet auf deine Freigabe|:count Beiträge und Ideen warten auf deine Freigabe',
        'approvals_waiting' => ':count deiner Beiträge oder Ideen wartet auf Freigabe|:count deiner Beiträge und Ideen warten auf Freigabe',
        'disconnected_named' => '„:name“ ist getrennt, daher werden keine Beiträge veröffentlicht.',
        'disconnected' => ':count Kanal ist getrennt, daher werden dort keine Beiträge veröffentlicht.|:count Kanäle sind getrennt, daher werden dort keine Beiträge veröffentlicht.',
        'failed' => ':count Beitrag konnte in den letzten 7 Tagen nicht veröffentlicht werden.|:count Beiträge konnten in den letzten 7 Tagen nicht veröffentlicht werden.',
        'missing_images' => ':count Beitrag der nächsten 7 Tage hat noch kein Bild.|:count Beiträge der nächsten 7 Tage haben noch kein Bild.',
        'buttons' => [
            'approve' => 'Freigeben',
            'view_waiting' => 'Ansehen',
            'view_posts' => 'Beiträge ansehen',
            'add_images' => 'Bilder hinzufügen',
        ],
    ],
    'pages' => [
        'title' => 'Deine Kanäle',
        'engagement_hint' => 'Interaktion: die letzten 28 Tage im Vergleich zu den 28 davor.',
        'empty' => 'Noch keine Kanäle verbunden.',
        'empty_ask_admin' => 'Damit hier Kanäle erscheinen, bitte einen Workspace-Admin, einen zu verbinden.',
        'today' => 'Heute :time',
        'connected' => 'Verbunden',
        'lost' => 'Getrennt',
        'columns' => [
            'page' => 'Kanal',
            'connection' => 'Verbindung',
            'week' => 'Diese Woche',
            'next' => 'Nächster Beitrag',
            'until' => 'Geplant bis',
            'engagement' => 'Interaktion',
        ],
    ],
];
