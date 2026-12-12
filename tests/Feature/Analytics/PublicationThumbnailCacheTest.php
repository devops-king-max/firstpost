<?php

declare(strict_types=1);

use App\Actions\Analytics\CachePublicationThumbnail;
use App\Models\AnalyticsPublication;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake(config('filesystems.default'));
});

test('a thumbnail is copied to our storage, so it stays after the network link expires', function () {
    Http::fake(['https://scontent.example/*' => Http::response('jpg-bytes', 200, ['Content-Type' => 'image/jpeg'])]);
    $publication = AnalyticsPublication::factory()->create(['preview_metadata' => ['thumbnail_url' => 'https://scontent.example/a.jpg']]);

    expect(CachePublicationThumbnail::execute($publication))->toBeTrue();

    $path = "medias/analytics-thumbnails/{$publication->id}.jpg";
    Storage::assertExists($path);
    expect($publication->fresh()->preview_metadata)->toEqual(['thumbnail_url' => Storage::url($path), 'cached' => true]);

    $this->artisan('analytics:cache-thumbnails')->assertSuccessful();
    Http::assertSentCount(1);
});

test('a link that expired and cannot be asked again leaves the publication as it was', function () {
    Http::fake(['*' => Http::response('URL signature expired', 403)]);
    $publication = AnalyticsPublication::factory()->create(['preview_metadata' => ['thumbnail_url' => 'https://scontent.example/old.jpg']]);

    expect(CachePublicationThumbnail::execute($publication))->toBeFalse()
        ->and($publication->fresh()->preview_metadata)->toBe(['thumbnail_url' => 'https://scontent.example/old.jpg']);
});
