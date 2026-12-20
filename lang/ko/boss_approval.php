<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => '이 게시물은 :email의 승인이 필요합니다. 승인 버튼이 있는 이메일이 발송되며, 직접 승인할 수는 없습니다.',
        'no_requester' => '이 게시물의 승인을 요청한 사람을 찾을 수 없습니다.',
    ],
    'when' => [
        'queue' => '채널의 다음 게시 시간에',
        'now' => '승인자가 승인하는 즉시',
    ],
    'mail' => [
        'subject' => ':name님이 게시물 승인을 요청했습니다',
        'title' => '승인이 필요한 게시물이 있습니다',
        'intro' => ':name님이 :workspace에서 이 게시물을 보냈습니다. 승인하기 전까지는 게시되지 않습니다.',
        'channel' => '채널',
        'when' => '게시 시점',
        'content' => '내용',
        'no_text' => '(텍스트가 없는 게시물입니다)',
        'button' => '검토하고 승인',
        'note' => '이 링크는 14일 동안 유효하며 계정이 없어도 열 수 있습니다.',
    ],
    'decided' => [
        'subject_approved' => '게시물이 승인되었습니다',
        'subject_rejected' => '게시물에 수정 요청이 있습니다',
        'feedback' => '승인자 피드백',
        'open' => 'FirstPost 열기',
    ],
    'page' => [
        'title' => '게시물 승인',
        'heading' => '게시물 승인',
        'intro' => '아래 게시물을 검토한 뒤 승인해 게시하거나 수정을 요청하세요.',
        'feedback_label' => '피드백',
        'feedback_hint' => '수정을 요청할 때 필수',
        'feedback_placeholder' => '무엇을 바꿔야 하나요? 작성자에게 이 피드백이 전달됩니다.',
        'approve' => '승인',
        'reject' => '수정 요청',
        'feedback_required' => '작성자가 무엇을 바꿔야 할지 알 수 있도록 피드백을 작성하세요.',
        'already' => '이미 처리된 게시물이거나 링크가 만료되어 더 이상 결정할 수 없습니다.',
        'approved' => '승인되었습니다. 게시 시점: :when.',
        'rejected' => '피드백과 함께 작성자에게 돌려보냈습니다.',
        'failed' => '승인하지 못했습니다: :message',
    ],
    'settings' => [
        'toggle' => '게시 전에 승인자 승인 받기',
        'hint' => '켜면 앱, API, MCP에서 만든 모든 게시물과 예약은 승인자가 이메일로 승인한 뒤에만 발송됩니다.',
        'needs_email' => '이 기능을 쓰려면 위에서 승인자 이메일을 설정하세요.',
    ],
];
