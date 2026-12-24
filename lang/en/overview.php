<?php

declare(strict_types=1);

return [
    'nav' => 'Overview',
    'title' => 'Overview',
    'actions' => [
        'title' => 'Needs your attention',
        'empty' => 'Nothing needs your attention. All is well.',
        'ask_admin' => 'Ask a workspace admin to reconnect.',
        'approvals_decide' => ':count post or idea is waiting for your approval|:count posts and ideas are waiting for your approval',
        'approvals_waiting' => ':count of your posts or ideas is waiting for approval|:count of your posts and ideas are waiting for approval',
        'disconnected_named' => '":name" is disconnected, so its posts can\'t go out.',
        'disconnected' => ':count channel is disconnected, so its posts can\'t go out.|:count channels are disconnected, so their posts can\'t go out.',
        'failed' => ':count post failed to publish in the last 7 days.|:count posts failed to publish in the last 7 days.',
        'missing_images' => ':count post due in the next 7 days has no image.|:count posts due in the next 7 days have no image.',
        'buttons' => [
            'approve' => 'Approve',
            'view_waiting' => 'View',
            'view_posts' => 'View posts',
            'add_images' => 'Add images',
        ],
    ],
    'pages' => [
        'title' => 'Your channels',
        'engagement_hint' => 'Engagement compares the last 28 days with the 28 before.',
        'empty' => 'No channels connected yet.',
        'empty_ask_admin' => 'To see your channels here, ask a workspace admin to connect one.',
        'today' => 'Today :time',
        'connected' => 'Connected',
        'lost' => 'Disconnected',
        'columns' => [
            'page' => 'Channel',
            'connection' => 'Connection',
            'week' => 'This week',
            'next' => 'Next post',
            'until' => 'Scheduled until',
            'engagement' => 'Engagement',
        ],
    ],
];
