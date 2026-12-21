<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Actions\Post\DeletePost;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Media\Type as MediaType;
use App\Enums\Post\CreatedVia;
use App\Enums\Post\PublishStatus;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Enums\PostPlatform\ContentType;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Media;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * The real post behind a scheduled content plan item. It is the one that shows in Lịch and Xuất bản and the one the
 * normal publisher sends, so the plan and the schedule always agree: the item only mirrors it (see
 * SyncContentPlanItemFromPost).
 */
class PostForContentPlanItem
{
    /**
     * Creates the item's post, or puts the one it already has back in the schedule with the item's current text,
     * images and time.
     */
    public static function schedule(ContentPlanItem $item, ?User $user, PostStatus $status = PostStatus::Scheduled): Post
    {
        $item->loadMissing('plan.brand.workspace.owner', 'plan.brand.socialAccount', 'images', 'post');

        return DB::transaction(function () use ($item, $user, $status): Post {
            // one post per item: the row is locked and its link read again, so a double click or a concurrent sync
            // finds the post the other one just made instead of creating a second
            $locked = ContentPlanItem::query()->whereKey($item->id)->lockForUpdate()->first(['id', 'post_id']);
            $post = $locked?->post_id === null ? null : Post::query()->find($locked->post_id);

            $item->setAttribute('post_id', $post?->id);
            $item->syncOriginalAttribute('post_id');
            $item->setRelation('post', $post);

            if (! $post instanceof Post) {
                $post = self::create($item, $user, $status);
                $item->update(['post_id' => $post->id]);

                return $post;
            }

            // a post already on the Page stays as it is: putting it back in the schedule would publish it twice
            if ($post->publish_status->wentOut()) {
                return $post;
            }

            $post->forceFill([
                'content' => self::content($item),
                'status' => $status,
                'schedule_mode' => $status === PostStatus::Scheduled ? ScheduleMode::Custom : null,
                'scheduled_at' => $item->publish_at,
                'publish_status' => PublishStatus::Pending,
                'error_message' => null,
                'error_context' => null,
                'retry_at' => null,
            ])->save();

            self::replaceMedia($post, $item);

            return $post;
        });
    }

    /**
     * The post as a draft at the item's time: it shows in the calendar and Xuất bản while the item still waits for
     * its caption or images, and goes out only once the item is scheduled.
     */
    public static function draft(ContentPlanItem $item, ?User $user = null): Post
    {
        return self::schedule($item, $user, PostStatus::Draft);
    }

    /**
     * Brings the post of an item that has not gone out up to date with the item's caption, time and images, without
     * changing its status. A failed or publishing post is left alone (a retry refreshes it).
     */
    public static function refreshUnsent(ContentPlanItem $item): void
    {
        if ($item->post_id === null) {
            return;
        }

        $item->loadMissing('images', 'post');
        $post = $item->post;

        if (! $post instanceof Post) {
            return;
        }

        if ($post->publish_status->wentOut() || ! in_array($post->status, [PostStatus::Scheduled, PostStatus::Draft], true)) {
            return;
        }

        // a scheduled post left without images is not ready any more: it waits as a draft until it has images again
        if ($item->status === ItemStatus::Scheduled && $item->images->isEmpty()) {
            $item->update(['status' => ItemStatus::Written]);
            $item->syncProgress();
            self::schedule($item->refresh(), null, PostStatus::Draft);

            return;
        }

        $content = self::content($item);

        if ($post->content !== $content || $post->scheduled_at?->ne($item->publish_at) === true || ($post->scheduled_at === null && $item->publish_at !== null)) {
            $post->forceFill(['content' => $content, 'scheduled_at' => $item->publish_at])->save();
        }

        if (! self::mediaIsCurrent($post, $item)) {
            self::replaceMedia($post, $item);
        }
    }

    /**
     * Whether the post already holds a copy of each of the item's images, in order.
     */
    private static function mediaIsCurrent(Post $post, ContentPlanItem $item): bool
    {
        $copied = $post->ownedMedia()->orderBy('order')->get()->map(fn (Media $media): mixed => data_get($media->meta, 'content_plan_image_id'))->all();

        return $copied === $item->images->sortBy('position')->pluck('id')->values()->all();
    }

    /**
     * Whether the item's post may be deleted along with it: one being published right now cannot.
     */
    public static function assertRemovable(ContentPlanItem $item): void
    {
        if ($item->post_id === null) {
            return;
        }

        if (Post::query()->find($item->post_id)?->status === PostStatus::Publishing) {
            throw ValidationException::withMessages(['publish' => __('content_plans.publish.busy', ['code' => $item->code])]);
        }
    }

    /**
     * Deletes the item's post when it has not gone out; a published one stays as it is.
     */
    public static function removeUnsent(ContentPlanItem $item): void
    {
        self::assertRemovable($item);

        $item->loadMissing('post');

        if (! $item->post instanceof Post || $item->post->publish_status->wentOut()) {
            return;
        }

        self::remove($item);
    }

    /**
     * Takes the post out of the schedule and deletes it: the item goes back to "has images".
     */
    public static function remove(ContentPlanItem $item): void
    {
        $item->loadMissing('post');
        $post = $item->post;

        if ($post instanceof Post) {
            DeletePost::execute($post);
        }

        $item->update(['post_id' => null]);
    }

    /**
     * A failed post is tried again at once, in the normal publisher.
     */
    public static function retry(ContentPlanItem $item): void
    {
        $item->loadMissing('post');
        $post = $item->post;

        if (! $post instanceof Post) {
            return;
        }

        if ($post->publish_status->wentOut()) {
            return;
        }

        $item->loadMissing('plan.brand.workspace.owner', 'plan.brand.socialAccount', 'images');

        $post->forceFill([
            'content' => self::content($item),
            'status' => PostStatus::Scheduled,
            'schedule_mode' => ScheduleMode::Custom,
            'scheduled_at' => now(),
            'publish_status' => PublishStatus::Pending,
            'error_message' => null,
            'error_context' => null,
            'retry_at' => null,
        ])->save();

        self::replaceMedia($post, $item);
    }

    private static function create(ContentPlanItem $item, ?User $user, PostStatus $status): Post
    {
        $brand = $item->plan->brand;
        $workspace = $brand->workspace;
        $account = $brand->socialAccount;

        $post = $workspace->posts()->forceCreate([
            'post_group_id' => (string) Str::uuid7(),
            'user_id' => $user?->id ?? $workspace->owner?->id,
            'content' => self::content($item),
            'media' => [],
            'status' => $status,
            'schedule_mode' => $status === PostStatus::Scheduled ? ScheduleMode::Custom : null,
            'created_via' => CreatedVia::ContentPlan,
            'scheduled_at' => $item->publish_at,
            'social_account_id' => $account->id,
            'platform' => $account->platform,
            ...$account->channelSnapshot(),
            'content_type' => ContentType::FacebookPost,
            'publish_status' => PublishStatus::Pending,
            'meta' => [],
        ]);

        self::replaceMedia($post, $item);

        return $post;
    }

    /**
     * The caption and hashtags as plain text, the way every other post stores its text.
     */
    private static function content(ContentPlanItem $item): string
    {
        return PublishToFacebookPage::message($item);
    }

    /**
     * Gives the post its own copy of each design image, in the item's order, so deleting either side never breaks
     * the other.
     */
    private static function replaceMedia(Post $post, ContentPlanItem $item): void
    {
        $post->ownedMedia()->get()->each(fn (Media $media) => $media->delete());

        $snapshot = $item->images->sortBy('position')->values()->map(function (ContentPlanImage $image, int $order) use ($post): array {
            $extension = pathinfo($image->path, PATHINFO_EXTENSION);
            $path = 'medias/'.Str::uuid().($extension === '' ? '' : ".{$extension}");

            Storage::put($path, Storage::disk($image->disk)->readStream($image->path));

            $media = Media::query()->create([
                'workspace_id' => $post->workspace_id,
                'post_id' => $post->id,
                'group_id' => (string) Str::uuid(),
                'collection' => Media::COLLECTION_MEDIA,
                'type' => MediaType::Image,
                'path' => $path,
                'original_filename' => $image->original_name,
                'mime_type' => $image->mime_type,
                'size' => $image->size,
                'order' => $order,
                'meta' => ['content_plan_image_id' => $image->id],
            ]);

            // the same item the composer stores on the post, so Lịch, Xuất bản and the publisher all read it
            return [
                'id' => $media->id,
                'path' => $media->path,
                'url' => $media->url,
                'type' => MediaType::Image->value,
                'mime_type' => $media->mime_type,
                'original_filename' => $media->original_filename,
                'size' => $media->size,
                'meta' => ['width' => $image->width, 'height' => $image->height],
            ];
        })->all();

        $post->forceFill(['media' => $snapshot])->save();
    }
}
