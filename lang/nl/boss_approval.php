<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Dit bericht moet worden goedgekeurd door :email. Die krijgt een e-mail met een knop om goed te keuren; je kunt het niet zelf goedkeuren.',
    ],
    'settings' => [
        'toggle' => 'Goedkeurder geeft akkoord vóór publicatie',
        'hint' => 'Als dit aan staat, wordt elk bericht of elke planning (vanuit de app, de API of MCP) pas verstuurd nadat de goedkeurder per e-mail akkoord heeft gegeven.',
        'needs_email' => 'Vul hierboven het e-mailadres van de goedkeurder in om dit te gebruiken.',
    ],
];
