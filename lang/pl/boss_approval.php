<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Ten post wymaga zatwierdzenia przez :email. Ta osoba dostanie e-mail z przyciskiem zatwierdzenia; nie możesz zatwierdzić go samodzielnie.',
    ],
    'settings' => [
        'toggle' => 'Publikacja dopiero po zatwierdzeniu',
        'hint' => 'Gdy włączone, każdy post lub zaplanowanie (z aplikacji, API lub MCP) zostaje wysłane dopiero po zatwierdzeniu e-mailem przez osobę zatwierdzającą.',
        'needs_email' => 'Aby z tego korzystać, ustaw powyżej e-mail osoby zatwierdzającej.',
    ],
];
