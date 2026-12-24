<?php

declare(strict_types=1);

return [
    'nav' => '总览',
    'title' => '总览',
    'actions' => [
        'title' => '需要处理',
        'empty' => '没有需要处理的事项，一切正常。',
        'ask_admin' => '请工作区管理员重新连接。',
        'approvals_decide' => ':count 条帖子和想法等待你审批',
        'approvals_waiting' => '你有 :count 条帖子和想法等待审批',
        'disconnected_named' => '“:name”已断开连接，帖子无法发布。',
        'disconnected' => ':count 个频道已断开连接，帖子无法发布。',
        'failed' => '过去 7 天有 :count 条帖子发布失败。',
        'missing_images' => '未来 7 天有 :count 条帖子还没有图片。',
        'buttons' => [
            'approve' => '审批',
            'view_waiting' => '查看',
            'view_posts' => '查看帖子',
            'add_images' => '添加图片',
        ],
    ],
    'pages' => [
        'title' => '你的频道',
        'engagement_hint' => '互动数据对比最近 28 天与之前的 28 天。',
        'empty' => '还没有连接任何频道。',
        'empty_ask_admin' => '要在这里看到频道，请让工作区管理员连接一个。',
        'today' => '今天 :time',
        'connected' => '已连接',
        'lost' => '已断开',
        'columns' => [
            'page' => '频道',
            'connection' => '连接',
            'week' => '本周',
            'next' => '下一条帖子',
            'until' => '排期至',
            'engagement' => '互动',
        ],
    ],
];
