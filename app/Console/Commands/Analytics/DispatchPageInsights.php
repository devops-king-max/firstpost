<?php

declare(strict_types=1);

namespace App\Console\Commands\Analytics;

use App\Enums\SocialAccount\Platform;
use App\Jobs\Analytics\SyncPageInsights;
use App\Models\SocialAccount;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('analytics:dispatch-page-insights')]
#[Description('Refresh the daily Page insights of every connected Facebook Page')]
class DispatchPageInsights extends Command
{
    public function handle(): int
    {
        SocialAccount::query()
            ->connected()
            ->where('platform', Platform::Facebook)
            ->with('workspace.account.subscriptions')
            ->lazyById(200)
            ->each(function (SocialAccount $channel): void {
                if ($channel->workspace->account->hasAppAccess()) {
                    SyncPageInsights::dispatch($channel->id);
                }
            });

        return self::SUCCESS;
    }
}
