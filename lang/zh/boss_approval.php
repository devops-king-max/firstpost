<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => '此帖子需要 :email 审批。对方会收到一封带有审批按钮的邮件；你不能自己审批。',
    ],
    'settings' => [
        'toggle' => '发布前需审批人确认',
        'hint' => '开启后，每篇帖子或排期（来自应用、API 或 MCP）都要等审批人通过邮件同意后才会发出。',
        'needs_email' => '请先在上方设置审批人邮箱。',
    ],
];
