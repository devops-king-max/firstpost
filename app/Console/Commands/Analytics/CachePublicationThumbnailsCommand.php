<?php

declare(strict_types=1);

namespace App\Console\Commands\Analytics;

use App\Actions\Analytics\CachePublicationThumbnail;
use App\Models\AnalyticsPublication;
use Illuminate\Console\Command;

/**
 * Stores our own copy of the thumbnails still pointing at a network's expiring link. Safe to run again.
 */
class CachePublicationThumbnailsCommand extends Command
{
    protected $signature = 'analytics:cache-thumbnails';

    protected $description = 'Store a copy of the publication thumbnails before the network links expire';

    public function handle(): int
    {
        $stored = 0;
        $failed = 0;

        AnalyticsPublication::query()
            ->with('socialAccount')
            ->whereNotNull('preview_metadata')
            ->lazyById()
            ->each(function (AnalyticsPublication $publication) use (&$stored, &$failed): void {
                if (data_get($publication->preview_metadata, 'cached') || blank(data_get($publication->preview_metadata, 'thumbnail_url'))) {
                    return;
                }

                CachePublicationThumbnail::execute($publication) ? $stored++ : $failed++;
            });

        $this->info("Stored {$stored} thumbnails, {$failed} could not be read.");

        return self::SUCCESS;
    }
}
