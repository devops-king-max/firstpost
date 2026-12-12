<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Actions\Post\DeletePost;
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
    public static function schedule(ContentPlanItem $item, ?User $user): Post
    {
        $item->loadMissing('plan.brand.workspace', 'plan.brand.socialAccount', 'images');

        return DB::transaction(function () use ($item, $user): Post {
            $post = $item->post;

            if (! $post instanceof Post) {
                $post = self::create($item, $user);
                $item->update(['post_id' => $post->id]);

                return $post;
            }

            $post->forceFill([
                'content' => self::content($item),
                'status' => PostStatus::Scheduled,
                'schedule_mode' => ScheduleMode::Custom,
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
     * Takes the post out of the schedule and deletes it: the item goes back to "has images".
     */
    public static function remove(ContentPlanItem $item): void
    {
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
        $post = $item->post;

        if (! $post instanceof Post) {
            return;
        }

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
    }

    private static function create(ContentPlanItem $item, ?User $user): Post
    {
        $brand = $item->plan->brand;
        $workspace = $brand->workspace;
        $account = $brand->socialAccount;

        $post = $workspace->posts()->forceCreate([
            'post_group_id' => (string) Str::uuid7(),
            'user_id' => $user?->id ?? $workspace->owner?->id,
            'content' => self::content($item),
            'media' => [],
            'status' => PostStatus::Scheduled,
            'schedule_mode' => ScheduleMode::Custom,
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
     * The caption and hashtags as the editor stores them: one paragraph per block, a line break for a new line.
     */
    private static function content(ContentPlanItem $item): string
    {
        return collect(preg_split('/\R{2,}/', PublishToFacebookPage::message($item)) ?: [])
            ->map(fn (string $block): string => trim($block))
            ->filter()
            ->map(fn (string $block): string => '<p>'.nl2br(e($block), false).'</p>')
            ->implode('');
    }

    /**
     * Gives the post its own copy of each design image, in the item's order, so deleting either side never breaks
     * the other.
     */
    private static function replaceMedia(Post $post, ContentPlanItem $item): void
    {
        $post->ownedMedia()->get()->each(fn (Media $media) => $media->delete());

        $item->images->sortBy('position')->values()->each(function (ContentPlanImage $image, int $order) use ($post): void {
            $extension = pathinfo($image->path, PATHINFO_EXTENSION);
            $path = 'medias/'.Str::uuid().($extension === '' ? '' : ".{$extension}");

            Storage::put($path, Storage::disk($image->disk)->readStream($image->path));

            Media::query()->create([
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
        });
    }
}
