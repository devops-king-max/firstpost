<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => "Cette publication doit être approuvée par :email. Cette personne recevra un e-mail avec un bouton d'approbation ; vous ne pouvez pas l'approuver vous-même.",
        'no_requester' => 'La personne qui a envoyé cette publication pour approbation est introuvable.',
    ],
    'when' => [
        'queue' => 'Au prochain créneau de publication du canal',
        'now' => "Dès que l'approbateur dit oui",
    ],
    'mail' => [
        'subject' => ":name vous demande d'approuver une publication",
        'title' => 'Une publication attend votre approbation',
        'intro' => ":name a envoyé cette publication dans :workspace. Elle ne partira pas tant que vous ne l'aurez pas approuvée.",
        'channel' => 'Canal',
        'when' => 'Date de publication',
        'content' => 'Contenu',
        'no_text' => "(La publication n'a pas de texte)",
        'button' => 'Relire et approuver',
        'note' => 'Le lien est valable 14 jours et ne nécessite aucun compte.',
    ],
    'decided' => [
        'subject_approved' => 'Votre publication a été approuvée',
        'subject_rejected' => 'Des modifications sont demandées sur votre publication',
        'feedback' => "Retour de l'approbateur",
        'open' => 'Ouvrir FirstPost',
    ],
    'page' => [
        'title' => 'Approuver une publication',
        'heading' => 'Approuver une publication',
        'intro' => "Relisez la publication ci-dessous, puis approuvez-la pour qu'elle parte ou demandez des modifications.",
        'feedback_label' => 'Retour',
        'feedback_hint' => 'obligatoire pour demander des modifications',
        'feedback_placeholder' => "Que faut-il changer ? L'auteur recevra ce retour.",
        'approve' => 'Approuver',
        'reject' => 'Demander des modifications',
        'feedback_required' => "Écrivez un retour pour que l'auteur sache quoi changer.",
        'already' => 'Cette publication a déjà été traitée ou le lien a expiré : vous ne pouvez plus vous prononcer.',
        'approved' => 'Approuvée. La publication part : :when.',
        'rejected' => "Renvoyée à l'auteur avec votre retour.",
        'failed' => "Impossible d'approuver : :message",
    ],
    'settings' => [
        'toggle' => "L'approbateur valide avant la publication",
        'hint' => "Si activé, chaque publication ou programmation (depuis l'app, l'API ou MCP) n'est envoyée qu'après le oui de l'approbateur par e-mail.",
        'needs_email' => "Renseignez l'e-mail de l'approbateur ci-dessus pour utiliser cette option.",
    ],
];
