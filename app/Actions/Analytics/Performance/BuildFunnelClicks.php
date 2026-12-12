<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Actions\Analytics\QueryLatestPublicationSnapshots;
use App\Actions\Analytics\ResolveAnalyticsAccountKey;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The "Desire" step of the marketing funnel: how many times people clicked the
 * posts of each Page (links, buttons, "see more"), in the period and in the one
 * before it, so the funnel can be read per Page and compared over time.
 */
class BuildFunnelClicks
{
    public function __construct(
        private readonly QueryLatestPublicationSnapshots $snapshots,
        private readonly ResolveAnalyticsAccountKey $accountKeys,
    ) {}

    /**
     * @param  Collection<int, SocialAccount>  $accounts
     * @return array<string, array{current: int, previous: int}> Keyed by social account id.
     */
    public function execute(Workspace $workspace, Collection $accounts, int $days, string $timezone): array
    {
        if ($accounts->isEmpty()) {
            return [];
        }

        $end = CarbonImmutable::now($timezone)->subDay()->startOfDay();
        $start = $end->subDays($days - 1);
        $previousEnd = $start->subDay();
        $previousStart = $previousEnd->subDays($days - 1);

        $keys = $accounts->mapWithKeys(fn (SocialAccount $account): array => [$this->accountKeys->for($account) => $account->id]);

        $current = $this->clicks($workspace, $keys, $start, $end);
        $previous = $this->clicks($workspace, $keys, $previousStart, $previousEnd);

        return $accounts->mapWithKeys(fn (SocialAccount $account): array => [
            $account->id => [
                'current' => $current[$account->id] ?? 0,
                'previous' => $previous[$account->id] ?? 0,
            ],
        ])->all();
    }

    /**
     * @param  Collection<string, string>  $keys  Analytics account key => social account id.
     * @return array<string, int> Social account id => clicks.
     */
    private function clicks(Workspace $workspace, Collection $keys, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $totals = [];

        $this->snapshots
            ->execute($workspace->id, $keys->keys()->all(), $start, $end->endOfDay())
            ->select(['publication.social_account_key', 'metric.metrics'])
            ->get()
            ->each(function (object $row) use ($keys, &$totals): void {
                $clicks = data_get(json_decode((string) $row->metrics, true), 'clicks.value');
                $id = $keys->get($row->social_account_key);

                if ($id !== null && is_numeric($clicks)) {
                    $totals[$id] = ($totals[$id] ?? 0) + (int) $clicks;
                }
            });

        return $totals;
    }
}
