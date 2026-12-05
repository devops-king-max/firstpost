<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'This post needs approval from :email. They will get an email with an approve button; you cannot approve it yourself.',
        'no_requester' => 'The person who sent this post for approval could not be found.',
    ],
    'when' => [
        'queue' => 'At the channel\'s next posting slot',
        'now' => 'Right after the approver says yes',
    ],
    'mail' => [
        'subject' => ':name asks you to approve a post',
        'title' => 'A post needs your approval',
        'intro' => ':name sent this post in :workspace. It will not go out until you approve it.',
        'channel' => 'Channel',
        'when' => 'When it goes out',
        'content' => 'Content',
        'no_text' => '(The post has no text)',
        'button' => 'Review and approve',
        'note' => 'The link works for 14 days and needs no account.',
    ],
    'decided' => [
        'subject_approved' => 'Your post was approved',
        'subject_rejected' => 'Changes were requested on your post',
        'feedback' => 'Approver\'s feedback',
        'open' => 'Open FirstPost',
    ],
    'page' => [
        'title' => 'Approve a post',
        'heading' => 'Approve a post',
        'intro' => 'Review the post below, then approve it to go out or ask for changes.',
        'feedback_label' => 'Feedback',
        'feedback_hint' => 'required when asking for changes',
        'feedback_placeholder' => 'What should change? The author will get this feedback.',
        'approve' => 'Approve',
        'reject' => 'Ask for changes',
        'feedback_required' => 'Please write feedback so the author knows what to change.',
        'already' => 'This post was already handled or the link is out of date, so it can no longer be decided.',
        'approved' => 'Approved. The post goes out: :when.',
        'rejected' => 'Sent back to the author with your feedback.',
        'failed' => 'Could not approve: :message',
    ],
    'settings' => [
        'toggle' => 'Approver signs off before posting',
        'hint' => 'When on, every post or schedule (from the app, the API or MCP) is only sent after the approver says yes by email.',
        'needs_email' => 'Set the approver email above to use this.',
    ],
];
