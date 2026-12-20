<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => "Questo post deve essere approvato da :email, che riceverà un'email con un pulsante per approvarlo. Non puoi approvarlo tu.",
    ],
    'settings' => [
        'toggle' => "Chi approva dà l'ok prima della pubblicazione",
        'hint' => "Se attivo, ogni post o programmazione (dall'app, dall'API o da MCP) viene inviato solo dopo che chi approva dà l'ok via email.",
        'needs_email' => "Imposta qui sopra l'email di chi approva per usare questa opzione.",
    ],
];
