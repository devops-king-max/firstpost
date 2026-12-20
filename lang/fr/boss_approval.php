<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => "Cette publication doit être approuvée par :email. Cette personne recevra un e-mail avec un bouton d'approbation ; vous ne pouvez pas l'approuver vous-même.",
    ],
    'settings' => [
        'toggle' => "L'approbateur valide avant la publication",
        'hint' => "Si activé, chaque publication ou programmation (depuis l'app, l'API ou MCP) n'est envoyée qu'après le oui de l'approbateur par e-mail.",
        'needs_email' => "Renseignez l'e-mail de l'approbateur ci-dessus pour utiliser cette option.",
    ],
];
