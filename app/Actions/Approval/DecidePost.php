<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Actions\Post\Approval\ApprovePost;
use App\Actions\Post\Approval\RejectPost;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * The approver's answer to a post, with their edits.
 */
class DecidePost
{
    /**
     * @param  array{content?: string|null, feedback?: string|null}  $review
     */
    public static function execute(Post $post, User $approver, bool $approved, array $review): void
    {
        if ($post->status !== PostStatus::PendingApproval) {
            throw ValidationException::withMessages(['post' => __('posts.approvals.errors.not_pending')]);
        }

        $content = data_get($review, 'content');
        $feedback = trim((string) data_get($review, 'feedback'));

        $post->update(array_filter([
            'content' => filled($content) && trim($content) !== trim((string) $post->content) ? $content : null,
            'approval_feedback' => filled($feedback) ? $feedback : null,
        ], filled(...)));

        if (! $approved) {
            RejectPost::execute($post, $approver);

            return;
        }

        // What the author asked for is kept: their queue slot or time, or going out now when they asked for that.
        $timed = $post->schedule_mode === ScheduleMode::Queue || $post->scheduled_at?->isFuture() === true;
        ApprovePost::execute($post->refresh(), $approver, $timed ? [] : ['publish_now' => true]);
    }
}
