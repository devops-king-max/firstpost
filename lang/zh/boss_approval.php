<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => '此帖子需要 :email 审批。对方会收到一封带有审批按钮的邮件；你不能自己审批。',
        'no_requester' => '找不到提交此帖子审批的人。',
    ],
    'when' => [
        'queue' => '在频道的下一个发布时段',
        'now' => '审批人通过后立即发布',
    ],
    'mail' => [
        'subject' => ':name 请你审批一篇帖子',
        'title' => '有一篇帖子需要你审批',
        'intro' => ':name 在 :workspace 中提交了这篇帖子。在你审批通过前，它不会发布。',
        'channel' => '频道',
        'when' => '发布时间',
        'content' => '内容',
        'no_text' => '（这篇帖子没有文字）',
        'button' => '查看并审批',
        'note' => '此链接 14 天内有效，无需账号。',
    ],
    'decided' => [
        'subject_approved' => '你的帖子已通过审批',
        'subject_rejected' => '你的帖子需要修改',
        'feedback' => '审批人的反馈',
        'open' => '打开 FirstPost',
    ],
    'page' => [
        'title' => '审批帖子',
        'heading' => '审批帖子',
        'intro' => '查看下方的帖子，然后通过发布或要求修改。',
        'feedback_label' => '反馈',
        'feedback_hint' => '要求修改时必填',
        'feedback_placeholder' => '需要改什么？作者会收到这条反馈。',
        'approve' => '通过',
        'reject' => '要求修改',
        'feedback_required' => '请填写反馈，让作者知道要改什么。',
        'already' => '这篇帖子已经处理过，或链接已过期，无法再做决定。',
        'approved' => '已通过。帖子发布时间：:when。',
        'rejected' => '已连同你的反馈退回给作者。',
        'failed' => '无法通过：:message',
    ],
    'settings' => [
        'toggle' => '发布前需审批人确认',
        'hint' => '开启后，每篇帖子或排期（来自应用、API 或 MCP）都要等审批人通过邮件同意后才会发出。',
        'needs_email' => '请先在上方设置审批人邮箱。',
    ],
];
