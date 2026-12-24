<?php

declare(strict_types=1);

namespace App\Actions\Overview;

use App\Actions\Analytics\Performance\BuildChannelScorecards;
use App\Enums\SocialAccount\Platform;
use App\Models\User;
use App\Models\Workspace;

/**
 * Each channel's change in engagement against the period before, as the Performance page shows it by default. Only
 * Facebook Pages have it; every other channel is null.
 */
class BuildOverviewEngagement
{
    public const int DAYS = 28;

    public function __construct(private BuildChannelScorecards $scorecards) {}

    /**
     * @return array<string, float|null>
     */
    public function execute(Workspace $workspace, User $user): array
    {
        $channels = $workspace->socialAccounts()->get();
        $cards = $this->scorecards->execute(
            $workspace,
            $channels->where('platform', Platform::Facebook)->values(),
            self::DAYS,
            $user->timezone ?? config('app.timezone'),
        );
        $changes = collect($cards)->mapWithKeys(fn (array $card): array => [$card['id'] => data_get($card, 'changes.engagements')]);

        return $channels->pluck('id')
            ->mapWithKeys(fn (string $id): array => [$id => $changes->get($id)])
            ->all();
    }
}
