<?php

declare(strict_types=1);

namespace App\Jobs\Analytics;

use App\Actions\Analytics\Performance\SyncFacebookPageInsights;
use App\Enums\SocialAccount\Platform;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;

/**
 * Refreshes a Facebook Page's daily insights. The first run reads the last 90 days;
 * later runs re-read the last week, since Meta keeps revising recent days.
 */
class SyncPageInsights implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    public const int RECENT_DAYS = 7;

    public function __construct(public string $socialAccountId)
    {
        $this->onQueue('analytics');
    }

    /** @return array<int, object> */
    public function middleware(): array
    {
        return [
            (new WithoutOverlapping("analytics-page-insights:{$this->socialAccountId}"))
                ->dontRelease()
                ->expireAfter($this->timeout + 30),
        ];
    }

    /** @return list<int> */
    public function backoff(): array
    {
        return [60, 600];
    }

    public function handle(SyncFacebookPageInsights $sync): void
    {
        $channel = SocialAccount::query()->connected()->find($this->socialAccountId);

        if ($channel === null || $channel->platform !== Platform::Facebook) {
            return;
        }

        $until = CarbonImmutable::now('UTC')->subDay();
        $hasHistory = AnalyticsPageDailyInsight::query()->where('social_account_id', $channel->id)->exists();
        $since = $hasHistory
            ? $until->subDays(self::RECENT_DAYS)
            : $until->subDays(SyncFacebookPageInsights::MAX_DAYS);

        $sync->execute($channel, $since, $until);
    }
}
