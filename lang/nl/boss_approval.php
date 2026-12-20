<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Dit bericht moet worden goedgekeurd door :email. Die krijgt een e-mail met een knop om goed te keuren; je kunt het niet zelf goedkeuren.',
        'no_requester' => 'De persoon die dit bericht ter goedkeuring heeft ingestuurd, is niet gevonden.',
    ],
    'when' => [
        'queue' => 'Op het volgende publicatiemoment van het kanaal',
        'now' => 'Direct na de goedkeuring',
    ],
    'mail' => [
        'subject' => ':name vraagt je een bericht goed te keuren',
        'title' => 'Een bericht wacht op je goedkeuring',
        'intro' => ':name heeft dit bericht ingestuurd in :workspace. Het gaat pas live als jij het goedkeurt.',
        'channel' => 'Kanaal',
        'when' => 'Wanneer het live gaat',
        'content' => 'Inhoud',
        'no_text' => '(Het bericht heeft geen tekst)',
        'button' => 'Bekijken en goedkeuren',
        'note' => 'De link werkt 14 dagen en je hebt geen account nodig.',
    ],
    'decided' => [
        'subject_approved' => 'Je bericht is goedgekeurd',
        'subject_rejected' => 'Er zijn aanpassingen gevraagd voor je bericht',
        'feedback' => 'Feedback van de goedkeurder',
        'open' => 'FirstPost openen',
    ],
    'page' => [
        'title' => 'Een bericht goedkeuren',
        'heading' => 'Een bericht goedkeuren',
        'intro' => 'Bekijk het bericht hieronder en keur het goed om het te publiceren, of vraag om aanpassingen.',
        'feedback_label' => 'Feedback',
        'feedback_hint' => 'verplicht als je om aanpassingen vraagt',
        'feedback_placeholder' => 'Wat moet er anders? De auteur krijgt deze feedback.',
        'approve' => 'Goedkeuren',
        'reject' => 'Aanpassingen vragen',
        'feedback_required' => 'Schrijf feedback zodat de auteur weet wat er moet veranderen.',
        'already' => 'Dit bericht is al afgehandeld of de link is verlopen, dus je kunt er niet meer over beslissen.',
        'approved' => 'Goedgekeurd. Het bericht gaat live: :when.',
        'rejected' => 'Teruggestuurd naar de auteur met je feedback.',
        'failed' => 'Goedkeuren mislukt: :message',
    ],
    'settings' => [
        'toggle' => 'Goedkeurder geeft akkoord vóór publicatie',
        'hint' => 'Als dit aan staat, wordt elk bericht of elke planning (vanuit de app, de API of MCP) pas verstuurd nadat de goedkeurder per e-mail akkoord heeft gegeven.',
        'needs_email' => 'Vul hierboven het e-mailadres van de goedkeurder in om dit te gebruiken.',
    ],
];
