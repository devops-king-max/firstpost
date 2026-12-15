<?php

declare(strict_types=1);

namespace App\Actions\Analytics\Performance;

use App\Models\AnalyticsPageDailyInsight;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * "Last week at a glance", like Meta Business Suite's weekly recap: what was
 * published in the last seven full days, how many people saw the content and
 * how many new people started a conversation. Built only from what the page
 * insights sync already stored; it never calls a network.
 */
class BuildWeeklyRecap
{
    /**
     * @param  Collection<int, SocialAccount>  $accounts
     * @return array{
     *     start: string,
     *     end: string,
     *     posts: int,
     *     viewers: int|null,
     *     new_contacts: int|null,
     *     series: list<array{date: string, viewers: int|null}>
     * }
     */
    public function execute(Workspace $workspace, Collection $accounts, string $timezone): array
    {
        $end = CarbonImmutable::now($timezone)->subDay()->startOfDay();
        $start = $end->subDays(6);
        $accountIds = $accounts->pluck('id')->all();

        $insights = AnalyticsPageDailyInsight::query()
            ->where('workspace_id', $workspace->id)
            ->whereIn('social_account_id', $accountIds)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $byDate = $insights->groupBy(fn (AnalyticsPageDailyInsight $row): string => $row->date->toDateString());

        $series = collect(range(0, 6))->map(function (int $offset) use ($start, $byDate): array {
            $date = $start->addDays($offset)->toDateString();

            return [
                'date' => $date,
                'viewers' => $this->sum($byDate->get($date, collect()), 'viewers'),
            ];
        })->all();

        $posts = Post::query()
            ->where('workspace_id', $workspace->id)
            ->whereIn('social_account_id', $accountIds)
            ->wentOut()
            ->whereBetween('published_at', [$start->utc(), $end->endOfDay()->utc()])
            ->count();

        return [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'posts' => $posts,
            'viewers' => $this->weeklyViewers($byDate->get($end->toDateString(), collect()), $series),
            'new_contacts' => $this->sum($insights, 'new_conversations'),
            'series' => $series,
        ];
    }

    /**
     * People who saw the content during the week, counted once: Meta's rolling
     * seven-day figure on the last day. Without it, the daily viewers added up,
     * which counts a person once per day they came back.
     *
     * @param  Collection<int, AnalyticsPageDailyInsight>  $lastDay
     * @param  list<array{date: string, viewers: int|null}>  $series
     */
    private function weeklyViewers(Collection $lastDay, array $series): ?int
    {
        $rolling = $this->sum($lastDay, 'viewers_7d');

        if ($rolling !== null) {
            return $rolling;
        }

        $daily = collect($series)->pluck('viewers')->filter(fn (?int $value): bool => $value !== null);

        if ($daily->isEmpty()) {
            return null;
        }

        return (int) $daily->sum();
    }

    /**
     * @param  Collection<int, AnalyticsPageDailyInsight>  $rows
     */
    private function sum(Collection $rows, string $metric): ?int
    {
        $values = $rows->map(fn (AnalyticsPageDailyInsight $row): ?float => $row->metric($metric))
            ->filter(fn (?float $value): bool => $value !== null);

        if ($values->isEmpty()) {
            return null;
        }

        return (int) $values->sum();
    }
}
