<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => '이 게시물은 :email의 승인이 필요합니다. 승인 버튼이 있는 이메일이 발송되며, 직접 승인할 수는 없습니다.',
    ],
    'settings' => [
        'toggle' => '게시 전에 승인자 승인 받기',
        'hint' => '켜면 앱, API, MCP에서 만든 모든 게시물과 예약은 승인자가 이메일로 승인한 뒤에만 발송됩니다.',
        'needs_email' => '이 기능을 쓰려면 위에서 승인자 이메일을 설정하세요.',
    ],
];
