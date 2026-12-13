<?php

declare(strict_types=1);

namespace App\Actions\Analytics;

use App\Enums\SocialAccount\Platform;
use App\Models\AnalyticsPublication;
use App\Support\Analytics\AnalyticsAccessToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Keeps our own copy of a publication's thumbnail. The network's image links are signed and stop working after a
 * while, so the analytics tables would show broken images. A link that already expired is asked again from
 * Facebook or Instagram. The copy's URL takes the place of the network's in `preview_metadata`.
 */
class CachePublicationThumbnail
{
    private const int MAX_BYTES = 5 * 1024 * 1024;

    private const array EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    /**
     * @return bool whether a copy is now stored
     */
    public static function execute(AnalyticsPublication $publication): bool
    {
        if (data_get($publication->preview_metadata, 'cached')) {
            return false;
        }

        $url = data_get($publication->preview_metadata, 'thumbnail_url');

        if (blank($url)) {
            return false;
        }

        return self::store($publication, (string) $url) || self::store($publication, self::freshUrl($publication));
    }

    private static function store(AnalyticsPublication $publication, ?string $url): bool
    {
        if (blank($url) || ! Str::startsWith($url, 'https://')) {
            return false;
        }

        try {
            $response = Http::timeout(20)->get($url);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $extension = data_get(self::EXTENSIONS, Str::before((string) $response->header('Content-Type'), ';'));

        if (! $response->successful() || $extension === null || strlen($response->body()) > self::MAX_BYTES) {
            return false;
        }

        // under medias/, the folder the storage bucket serves publicly
        $path = "medias/analytics-thumbnails/{$publication->id}.{$extension}";

        if (! Storage::put($path, $response->body())) {
            return false;
        }

        $publication->forceFill(['preview_metadata' => ['thumbnail_url' => Storage::url($path), 'cached' => true]])->save();

        return true;
    }

    private static function freshUrl(AnalyticsPublication $publication): ?string
    {
        $account = $publication->socialAccount;

        if ($account === null) {
            return null;
        }

        [$api, $fields] = match ($publication->platform) {
            Platform::Facebook => [config('trypost.platforms.facebook.graph_api'), 'full_picture'],
            Platform::Instagram => [config('trypost.platforms.instagram.graph_api'), 'thumbnail_url,media_url'],
            Platform::InstagramFacebook => [config('trypost.platforms.instagram-facebook.graph_api'), 'thumbnail_url,media_url'],
            default => [null, null],
        };

        if ($api === null) {
            return null;
        }

        try {
            $response = Http::timeout(20)->get("{$api}/{$publication->remote_id}", [
                'fields' => $fields,
                'access_token' => AnalyticsAccessToken::for($account),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }

        return $response->json('full_picture') ?? $response->json('thumbnail_url') ?? $response->json('media_url');
    }
}
