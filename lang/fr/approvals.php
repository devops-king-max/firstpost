<?php

declare(strict_types=1);

return [
    'nav' => 'Approbations',
    'title_approver' => 'Approuver les publications',
    'title_staff' => 'Retours du responsable',
    'subtitle_approver' => 'Relisez, modifiez et commentez ce qui est en attente. Les éléments approuvés sont programmés automatiquement sur leurs canaux.',
    'subtitle_staff' => "Le résultat de l'approbation et les retours sur ce que vous avez envoyé.",
    'no_approver' => "Aucun approbateur pour l'instant. Allez dans Paramètres → Espace de travail et saisissez l'e-mail du compte du responsable.",
    'empty_approver' => "Rien n'attend votre approbation.",
    'empty_staff' => "Vous n'avez rien envoyé pour approbation.",
    'group' => [
        'pending' => "En attente d'approbation",
        'decided' => 'Traité',
    ],
    'status' => [
        'pending' => 'En attente',
        'approved' => 'Approuvé',
        'rejected' => 'À modifier',
    ],
    'kind' => [
        'idea' => 'Idée',
        'post' => 'Publication',
        'plan' => 'Plan de contenu',
    ],
    'title_placeholder' => 'Titre',
    'feedback_placeholder' => "Commentaire ou retour pour l'équipe (obligatoire en cas de renvoi)",
    'approve' => 'Approuver et programmer',
    'reject' => 'Renvoyer pour modifications',
    'edited' => 'Le responsable a modifié ce contenu',
    'feedback_label' => 'Retour du responsable',
    'planned_for' => 'Prévu le :time',
    'planned_passed' => 'L’heure prévue est passée. Si vous approuvez, la publication prend le prochain créneau libre des horaires de la chaîne.',
    'approve_selected' => 'Approuver la sélection (:count)',
    'select_all' => 'Tout sélectionner',
    'select' => 'Sélectionner cet élément',
    'bulk_failed' => 'Non approuvés : :count. La raison est indiquée sur chaque élément.',
    'plan_time_passed' => 'L\'heure prévue est passée. Si vous approuvez, la publication reste en brouillon jusqu\'à ce que l\'équipe fixe une nouvelle heure.',
];
