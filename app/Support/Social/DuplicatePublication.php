<?php

declare(strict_types=1);

namespace App\Support\Social;

use App\Enums\Post\PublishStatus;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;

/**
 * One text goes to a channel once. A post whose text is already live on its channel (published, being published or
 * waiting for the network's review) is not sent again: a second copy scheduled by the content plan, or published by
 * hand on top of one that already went out, would show twice on the Page. A copy deleted on the network no longer
 * counts, so the user can publish it again after removing the first one. A recurring post repeats its text on purpose,
 * so its occurrences are never held back.
 */
class DuplicatePublication
{
    /** Only posts published this recently are compared: an older text may be posted again on purpose. */
    public const int WINDOW_DAYS = 90;

    /** Two jobs for the same text wait on each other this long, so only one of them goes out. */
    private const int LOCK_SECONDS = 30;

    /** The statuses of a post that is on the network, or about to be. */
    private const array LIVE_STATUSES = [
        PublishStatus::Publishing,
        PublishStatus::PendingReview,
        PublishStatus::Published,
    ];

    /**
     * Marks the post as publishing unless another post of the channel already carries its text; returns that post
     * instead. The check and the mark run under one lock per channel and text, so two copies due at the same minute
     * cannot both pass.
     */
    public static function claim(Post $post): ?Post
    {
        $text = self::text($post->content);

        if ($text === '' || $post->social_account_id === null || $post->isRecurring()) {
            $post->markPublicationPublishing();

            return null;
        }

        $key = "publish-once:{$post->social_account_id}:".md5($text);

        return Cache::lock($key, self::LOCK_SECONDS)->block(self::LOCK_SECONDS, function () use ($post, $text): ?Post {
            $twin = self::twin($post, $text);

            if ($twin instanceof Post) {
                return $twin;
            }

            $post->markPublicationPublishing();

            return null;
        });
    }

    /**
     * The text as the reader sees it: markup gone, entities decoded and every run of spaces and line breaks one
     * space, so the composer's HTML and the content plan's plain text compare equal.
     */
    public static function text(?string $content): string
    {
        $plain = html_entity_decode((string) preg_replace('/<[^>]*>/', ' ', (string) $content), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/[\s\x{00A0}]+/u', ' ', $plain));
    }

    private static function twin(Post $post, string $text): ?Post
    {
        return Post::query()
            ->where('social_account_id', $post->social_account_id)
            ->whereKeyNot($post->id)
            ->whereIn('publish_status', self::LIVE_STATUSES)
            ->where(fn ($query) => $query
                ->where('publication_updated_at', '>=', now()->subDays(self::WINDOW_DAYS))
                ->orWhere('published_at', '>=', now()->subDays(self::WINDOW_DAYS)))
            ->get(['id', 'content', 'published_at'])
            ->first(fn (Post $candidate): bool => self::text($candidate->content) === $text);
    }
}
