<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Dieser Beitrag muss von :email freigegeben werden. Diese Person bekommt eine E-Mail mit einem Freigabe-Button; du kannst ihn nicht selbst freigeben.',
        'no_requester' => 'Die Person, die diesen Beitrag zur Freigabe eingereicht hat, wurde nicht gefunden.',
    ],
    'when' => [
        'queue' => 'Zum nächsten Posting-Slot des Kanals',
        'now' => 'Direkt nach der Freigabe',
    ],
    'mail' => [
        'subject' => ':name bittet dich, einen Beitrag freizugeben',
        'title' => 'Ein Beitrag wartet auf deine Freigabe',
        'intro' => ':name hat diesen Beitrag in :workspace eingereicht. Er wird erst veröffentlicht, wenn du ihn freigibst.',
        'channel' => 'Kanal',
        'when' => 'Veröffentlichung',
        'content' => 'Inhalt',
        'no_text' => '(Der Beitrag hat keinen Text)',
        'button' => 'Prüfen und freigeben',
        'note' => 'Der Link ist 14 Tage gültig und braucht kein Konto.',
    ],
    'decided' => [
        'subject_approved' => 'Dein Beitrag wurde freigegeben',
        'subject_rejected' => 'Für deinen Beitrag wurden Änderungen angefragt',
        'feedback' => 'Feedback der freigebenden Person',
        'open' => 'FirstPost öffnen',
    ],
    'page' => [
        'title' => 'Beitrag freigeben',
        'heading' => 'Beitrag freigeben',
        'intro' => 'Prüfe den Beitrag unten und gib ihn dann frei oder bitte um Änderungen.',
        'feedback_label' => 'Feedback',
        'feedback_hint' => 'Pflicht, wenn du Änderungen anfragst',
        'feedback_placeholder' => 'Was soll sich ändern? Die Autorin oder der Autor bekommt dieses Feedback.',
        'approve' => 'Freigeben',
        'reject' => 'Änderungen anfragen',
        'feedback_required' => 'Schreib ein Feedback, damit klar ist, was geändert werden soll.',
        'already' => 'Dieser Beitrag wurde schon bearbeitet oder der Link ist veraltet, daher kann nicht mehr entschieden werden.',
        'approved' => 'Freigegeben. Der Beitrag wird veröffentlicht: :when.',
        'rejected' => 'Mit deinem Feedback zurückgeschickt.',
        'failed' => 'Freigabe nicht möglich: :message',
    ],
    'settings' => [
        'toggle' => 'Chef gibt vor dem Posten frei',
        'hint' => 'Wenn aktiviert, wird jeder Beitrag und jede Planung (aus der App, über die API oder MCP) erst gesendet, nachdem die freigebende Person per E-Mail zugestimmt hat.',
        'needs_email' => 'Trage oben die E-Mail der freigebenden Person ein, um das zu nutzen.',
    ],
];
