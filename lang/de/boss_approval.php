<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Dieser Beitrag muss von :email freigegeben werden. Diese Person bekommt eine E-Mail mit einem Freigabe-Button; du kannst ihn nicht selbst freigeben.',
    ],
    'settings' => [
        'toggle' => 'Chef gibt vor dem Posten frei',
        'hint' => 'Wenn aktiviert, wird jeder Beitrag und jede Planung (aus der App, über die API oder MCP) erst gesendet, nachdem die freigebende Person per E-Mail zugestimmt hat.',
        'needs_email' => 'Trage oben die E-Mail der freigebenden Person ein, um das zu nutzen.',
    ],
];
