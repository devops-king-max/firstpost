<?php

declare(strict_types=1);

namespace App\Actions\Post;

use App\Models\Post;
use App\Models\TrackedLink;
use App\Support\UrlDetector;
use Illuminate\Support\Str;

/**
 * Swaps the web links in a caption for tracked short links just before the post
 * goes out, so clicks can be counted by source. Retrying the same post reuses
 * the same short links. Nothing is rewritten while the app is not reachable from
 * the internet (localhost, .test...), since people could not open the short link.
 */
class TrackLinksInContent
{
    public function execute(Post $post, string $content): string
    {
        if (! $this->enabled()) {
            return $content;
        }

        return (string) preg_replace_callback(UrlDetector::URL_PATTERN, function (array $match) use ($post): string {
            $url = UrlDetector::trimTrailingPunctuation($match[0]);
            $rest = substr($match[0], strlen($url));

            if ($this->skips($url)) {
                return $match[0];
            }

            $link = TrackedLink::query()->firstOrCreate(
                ['post_id' => $post->id, 'destination_url' => $url],
                [
                    'workspace_id' => $post->workspace_id,
                    'social_account_id' => $post->social_account_id,
                    'code' => $this->code(),
                ],
            );

            return $link->url().$rest;
        }, $content);
    }

    public function enabled(): bool
    {
        if (! config('trypost.link_tracking.enabled')) {
            return false;
        }

        $host = parse_url((string) config('trypost.link_tracking.base_url'), PHP_URL_HOST);

        if (! is_string($host) || $host === '' || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return false;
        }

        return ! Str::endsWith($host, ['.localhost', '.test', '.local', '.internal']);
    }

    /** Facebook's own links and links that already point at this app stay as they are. */
    private function skips(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        $own = parse_url((string) config('trypost.link_tracking.base_url'), PHP_URL_HOST);

        if (! is_string($host)) {
            return true;
        }

        $host = strtolower($host);

        return $host === $own
            || Str::endsWith($host, ['facebook.com', 'fb.com', 'fb.me']);
    }

    private function code(): string
    {
        do {
            $code = Str::lower(Str::random(7));
        } while (TrackedLink::query()->where('code', $code)->exists());

        return $code;
    }
}
