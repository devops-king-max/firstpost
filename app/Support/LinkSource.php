<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Tells where a click on a tracked link came from, from the Referer header and
 * the user agent. A click with no referrer is a link that was copied and pasted
 * or opened from an app that hides it, which is what "direct" means here.
 */
final class LinkSource
{
    public const array SOURCES = ['facebook', 'messenger', 'instagram', 'zalo', 'google', 'other_site', 'direct'];

    /** Link-preview crawlers and bots: Facebook fetches the link when a post is published, which is no visit. */
    private const string BOT_PATTERN = '/facebookexternalhit|facebot|meta-externalagent|bot\b|crawler|spider|preview|curl|wget|python-requests/i';

    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;
    }

    public static function host(?string $referrer): ?string
    {
        if ($referrer === null || $referrer === '') {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);

        return is_string($host) && $host !== '' ? strtolower($host) : null;
    }

    public static function classify(?string $referrer): string
    {
        $host = self::host($referrer);

        return match (true) {
            $host === null => 'direct',
            self::matches($host, ['messenger.com']) => 'messenger',
            self::matches($host, ['instagram.com']) => 'instagram',
            self::matches($host, ['zalo.me', 'zaloapp.com', 'zalo.vn']) => 'zalo',
            self::matches($host, ['facebook.com', 'fb.com', 'fb.me']) => 'facebook',
            str_contains($host, 'google.') => 'google',
            default => 'other_site',
        };
    }

    /** @param  list<string>  $domains */
    private static function matches(string $host, array $domains): bool
    {
        foreach ($domains as $domain) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return true;
            }
        }

        return false;
    }
}
