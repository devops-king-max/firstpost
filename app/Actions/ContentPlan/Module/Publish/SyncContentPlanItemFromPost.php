<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\ContentPlanItem;
use App\Models\Post;

/**
 * Keeps a content plan item in step with its real post: whatever happens to the post in Lịch or Xuất bản (moved to
 * another time, published, failed, turned back into a draft, deleted) shows on the plan.
 */
class SyncContentPlanItemFromPost
{
    public static function handle(Post $post): void
    {
        $item = ContentPlanItem::query()->where('post_id', $post->id)->first();

        if (! $item instanceof ContentPlanItem) {
            return;
        }

        if ($post->status === PostStatus::Published) {
            $item->update([
                'status' => ItemStatus::Published,
                'post_url' => $post->platform_url ?? $item->post_url,
                'published_at' => $post->published_at ?? now(),
                'publishing_at' => null,
                'next_attempt_at' => null,
                'publish_error' => null,
            ]);

            return;
        }

        if ($post->status === PostStatus::Failed) {
            $item->update([
                'status' => ItemStatus::Failed,
                'publish_error' => $post->error_message,
                'publishing_at' => null,
            ]);

            return;
        }

        if ($post->status === PostStatus::Scheduled || $post->status === PostStatus::Publishing) {
            $item->update([
                'status' => ItemStatus::Scheduled,
                'publish_at' => $post->scheduled_at ?? $item->publish_at,
                'publish_error' => null,
            ]);

            return;
        }

        // back to a draft: a scheduled or failed item waits again, one still being prepared stays as it is
        if ($item->status === ItemStatus::Scheduled || $item->status === ItemStatus::Failed) {
            $item->update(['status' => ItemStatus::HasMedia, 'keep_off_calendar' => true, 'publishing_at' => null]);
        }
    }

    /**
     * The post is being deleted (before the database clears the link): a post that was still waiting goes back to "has images"; a published one stays as it is.
     */
    public static function deleted(Post $post): void
    {
        $item = ContentPlanItem::query()->where('post_id', $post->id)->first();

        if (! $item instanceof ContentPlanItem) {
            return;
        }

        if ($item->status === ItemStatus::Scheduled || $item->status === ItemStatus::Failed) {
            // someone deleted a waiting post: it stays off the calendar until it is scheduled again by hand
            $item->update(['post_id' => null, 'status' => ItemStatus::HasMedia, 'keep_off_calendar' => true, 'publishing_at' => null, 'publish_error' => null]);

            return;
        }

        $item->update(['post_id' => null]);
    }
}
