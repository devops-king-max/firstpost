<?php

declare(strict_types=1);

return [
    'nav' => 'Approvals',
    'title_approver' => 'Approve posts',
    'title_staff' => 'Feedback from the boss',
    'subtitle_approver' => 'Review, edit and comment on what is waiting. Approved items are scheduled on their channels automatically.',
    'subtitle_staff' => 'The approval result and feedback on what you sent.',
    'no_approver' => 'There is no approver yet. Go to Settings → Workspace and enter the boss\'s account email.',
    'empty_approver' => 'Nothing is waiting for your approval.',
    'empty_staff' => 'You have not sent anything for approval.',
    'group' => [
        'pending' => 'Waiting for approval',
        'decided' => 'Decided',
    ],
    'status' => [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Needs changes',
    ],
    'kind' => [
        'idea' => 'Idea',
        'post' => 'Post',
        'plan' => 'Content plan',
    ],
    'title_placeholder' => 'Title',
    'feedback_placeholder' => 'Comment or feedback for the team (required when sending back)',
    'approve' => 'Approve and schedule',
    'reject' => 'Send back for changes',
    'edited' => 'The boss edited this content',
    'feedback_label' => 'Boss feedback',
    'planned_for' => 'Planned for :time',
    'planned_passed' => 'The planned time has passed. If you approve, the post goes to the next free slot of the channel\'s posting times.',
    'approve_selected' => 'Approve selected (:count)',
    'select_all' => 'Select all',
    'select' => 'Select this item',
    'bulk_failed' => ':count items couldn\'t be approved. The reason is on each one.',
    'plan_time_passed' => 'The planned time has passed. If you approve, the post stays a draft until the team sets a new time.',
];
