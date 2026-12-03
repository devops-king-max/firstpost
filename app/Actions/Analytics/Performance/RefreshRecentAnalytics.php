<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Enums\Analytics\SyncCollector;
use App\Enums\SocialAccount\Platform;
use App\Jobs\Analytics\CollectAccountDailySnapshot;
use App\Jobs\Analytics\CollectPublicationMetrics;
use App\Jobs\Analytics\DiscoverAccountPublications;
use App\Jobs\Analytics\SyncPageInsights;
use App\Models\AnalyticsPublication;
use App\Models\SocialAccount;
use App\Support\Analytics\SyncCadence;
use Carbon\CarbonImmutable;

/**
 * Keeps Insights close to live between the daily runs: re-reads a channel's
 * follower count, looks for new posts, re-reads the posts that are still
 * moving (the last week), and for a Facebook Page its own insights.
 *
 * X bills every read, so it keeps its daily cadence and is skipped here.
 */
class RefreshRecentAnalytics
{
    /** Posts older than this barely move, so the daily run is enough for them. */
    public const int RECENT_DAYS = 7;

    /**
     * @return int How many posts were queued for a fresh read.
     */
    public function execute(SocialAccount $channel, bool $includePageInsights = true): int
    {
        if ($channel->platform === Platform::X || ! in_array($channel->platform->value, Platform::analyticsValues(), true)) {
            return 0;
        }

        $now = CarbonImmutable::now('UTC');
        $today = $now->toDateString();

        CollectAccountDailySnapshot::dispatch($channel->id, $today, refresh: true);

        $discovery = $channel->analyticsSyncStates()
            ->where('collector', SyncCollector::PublicationDiscovery)
            ->first();

        if ($discovery !== null) {
            DiscoverAccountPublications::dispatch($channel->id, $discovery->id);
        }

        $queued = 0;

        AnalyticsPublication::query()
            ->available()
            ->where('social_account_id', $channel->id)
            ->where('provider_published_at', '<=', $now->subMinutes(SyncCadence::FIRST_READ_DELAY_MINUTES))
            ->where('provider_published_at', '>=', $now->subDays(self::RECENT_DAYS)->startOfDay())
            ->lazyById(100)
            ->each(function (AnalyticsPublication $publication) use ($today, &$queued): void {
                CollectPublicationMetrics::dispatch($publication->id, $today, refreshSameDay: true);
                $queued++;
            });

        if ($includePageInsights && $channel->platform === Platform::Facebook) {
            SyncPageInsights::dispatch($channel->id);
        }

        return $queued;
    }
}
