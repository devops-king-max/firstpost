<?php

declare(strict_types=1);

namespace App\Console\Commands\Analytics;

use App\Actions\Analytics\Performance\RefreshRecentAnalytics;
use App\Models\SocialAccount;
use Carbon\CarbonImmutable;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('analytics:refresh-recent')]
#[Description('Re-read followers, new posts and the last week of post metrics so Insights stays close to live')]
class RefreshRecentAnalyticsCommand extends Command
{
    public function handle(RefreshRecentAnalytics $refresh): int
    {
        // Runs every 15 minutes; a Facebook Page's own insights move slower, so every other run reads them.
        $withPageInsights = CarbonImmutable::now('UTC')->minute % 30 < 15;

        SocialAccount::query()
            ->connected()
            ->includedInAnalytics()
            ->with('workspace.account.subscriptions')
            ->lazyById(100)
            ->each(function (SocialAccount $channel) use ($refresh, $withPageInsights): void {
                if ($channel->workspace->account->hasAppAccess()) {
                    $refresh->execute($channel, $withPageInsights);
                }
            });

        return self::SUCCESS;
    }
}
