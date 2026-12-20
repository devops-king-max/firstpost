<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'This post needs approval from :email. They will get an email with an approve button; you cannot approve it yourself.',
    ],
    'settings' => [
        'toggle' => 'Approver signs off before posting',
        'hint' => 'When on, every post or schedule (from the app, the API or MCP) is only sent after the approver says yes by email.',
        'needs_email' => 'Set the approver email above to use this.',
    ],
];
