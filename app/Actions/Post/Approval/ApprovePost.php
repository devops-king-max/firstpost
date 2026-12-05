<?php

declare(strict_types=1);

namespace App\Actions\Post\Approval;

use App\Actions\Idea\Approval\SyncIdeaWithPostApproval;
use App\Actions\Post\UpdatePost;
use App\Enums\Post\Action as PostAction;
use App\Enums\Post\QueuePosition;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Models\Post;
use App\Models\User;
use App\Support\PostApproval;
use App\Support\PostStatusRules;
use Illuminate\Validation\ValidationException;

class ApprovePost
{
    /**
     * Schedules a pending post exactly as its author asked (queue position or
     * time), or at the approver's `scheduled_at` / `publish_now` choice.
     *
     * @param  array{publish_now?: bool, scheduled_at?: string|null}  $choice
     * @return array{post: Post, action: PostAction|null}
     */
    public static function execute(Post $post, User $approver, array $choice = []): array
    {
        $workspace = $post->workspace;

        // With the approver's gate on, only the approver can say yes (here by signing in, or by the emailed link).
        if (PostApproval::needsApproverReview($workspace) && strcasecmp((string) $approver->email, (string) $workspace->idea_approver_email) !== 0) {
            throw ValidationException::withMessages(['post' => __('boss_approval.errors.only_approver', ['email' => (string) $workspace->idea_approver_email])]);
        }

        return self::approve($post, $approver, $choice);
    }

    /**
     * The approver's yes from the emailed link: they have no account, so the post is approved on
     * behalf of whoever asked for it and the approver's email is recorded as the one who approved.
     *
     * @param  array{publish_now?: bool, scheduled_at?: string|null}  $choice
     * @return array{post: Post, action: PostAction|null}
     */
    public static function byApproverEmail(Post $post, array $choice = []): array
    {
        $actor = $post->approvalRequester();

        if ($actor === null) {
            throw ValidationException::withMessages(['post' => __('boss_approval.errors.no_requester')]);
        }

        $result = self::approve($post, $actor, $choice);

        $result['post']->update([
            'approved_by' => null,
            'approved_by_email' => $post->workspace->idea_approver_email,
        ]);

        return $result;
    }

    /**
     * @param  array{publish_now?: bool, scheduled_at?: string|null}  $choice
     * @return array{post: Post, action: PostAction|null}
     */
    private static function approve(Post $post, User $approver, array $choice): array
    {
        return PostApproval::whilePending($post, fn (): array => PostApproval::asApproverDecision(function () use ($post, $approver, $choice): array {
            $data = match (true) {
                (bool) data_get($choice, 'publish_now') => ['status' => PostStatus::Publishing->value],
                filled(data_get($choice, 'scheduled_at')) => [
                    'status' => PostStatus::Scheduled->value,
                    'scheduled_at' => data_get($choice, 'scheduled_at'),
                ],
                $post->schedule_mode === ScheduleMode::Queue => [
                    'status' => PostStatus::Scheduled->value,
                    'queue' => ($post->approval_queue_position ?? QueuePosition::Next)->value,
                ],
                $post->scheduled_at?->isFuture() === true => [
                    'status' => PostStatus::Scheduled->value,
                    'scheduled_at' => $post->scheduled_at->toIso8601String(),
                ],
                default => throw ValidationException::withMessages(['scheduled_at' => __('posts.approvals.errors.time_passed')]),
            };

            PostStatusRules::assertStoredPostPublishable($post);

            $result = UpdatePost::execute($post->workspace, $post, $data, $approver);

            SyncIdeaWithPostApproval::execute($result['post'], true);

            return $result;
        }));
    }
}
