<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Esta publicación necesita la aprobación de :email. Recibirá un email con un botón para aprobarla; no puedes aprobarla tú.',
    ],
    'settings' => [
        'toggle' => 'El responsable aprueba antes de publicar',
        'hint' => 'Si está activado, cada publicación o programación (desde la app, la API o MCP) solo se envía después de que el responsable la apruebe por email.',
        'needs_email' => 'Indica arriba el email del responsable para usar esto.',
    ],
];
