<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Este post precisa da aprovação de :email. Essa pessoa vai receber um e-mail com o botão de aprovar; você não pode aprová-lo.',
    ],
    'settings' => [
        'toggle' => 'Aprovador valida antes de publicar',
        'hint' => 'Quando ativado, todo post ou agendamento (pelo app, pela API ou pelo MCP) só é enviado depois que o aprovador disser sim por e-mail.',
        'needs_email' => 'Informe o e-mail do aprovador acima para usar isto.',
    ],
];
