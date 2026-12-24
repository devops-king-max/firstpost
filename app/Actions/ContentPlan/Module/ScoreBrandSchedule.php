<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Actions\Analytics\QueryLatestPublicationSnapshots;
use App\Actions\Analytics\ResolveAnalyticsAccountKey;
use App\Models\BrandProfile;
use App\Models\SocialAccount;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Says how the posts a brand's Page published at each weekday and hour of its weekly schedule did
 * against the Page's own average, and offers a better hour that was already tried for a weak one.
 * Engagements are read as the performance dashboard's top posts read them; a post without a reading
 * yet is left out rather than counted as zero.
 */
class ScoreBrandSchedule
{
    public const int LOOKBACK_DAYS = 90;

    public const int MIN_POSTS = 3;

    /** An entry this far under the Page average, or further, is offered another time. */
    private const int WEAK_PERCENT = -20;

    public function __construct(
        private readonly QueryLatestPublicationSnapshots $snapshots,
        private readonly ResolveAnalyticsAccountKey $accountKeys,
    ) {}

    /**
     * @return list<array{day: int, time: string, posts: int, average_engagements: float|null, difference_percent: int|null, state: string, suggestion: array{day: int, time: string}|null}>
     */
    public function execute(BrandProfile $brand): array
    {
        $entries = collect($brand->default_schedule ?? []);
        $page = $this->page($brand);

        if ($page === null) {
            return $entries->map(fn (array $entry): array => $this->row($entry, 0, 'no_channel'))->values()->all();
        }

        $posts = $this->posts($brand, $page);
        $pageAverage = (float) $posts->avg('engagements');
        $buckets = $posts->groupBy('bucket');
        $scheduled = $entries->map(fn (array $entry): string => $this->bucketOfEntry($entry));
        $best = $this->bestUnscheduledBucket($buckets, $scheduled, $pageAverage);

        return $entries->map(function (array $entry) use ($buckets, $pageAverage, $best): array {
            $bucket = $buckets->get($this->bucketOfEntry($entry), collect());

            if ($bucket->count() < self::MIN_POSTS) {
                return $this->row($entry, $bucket->count(), 'not_enough_data');
            }

            return $this->scoredRow($entry, $bucket, $pageAverage, $best);
        })->values()->all();
    }

    private function page(BrandProfile $brand): ?SocialAccount
    {
        if (blank($brand->social_account_id)) {
            return null;
        }

        return SocialAccount::query()->where('workspace_id', $brand->workspace_id)->find($brand->social_account_id);
    }

    /**
     * @return Collection<int, array{bucket: string, engagements: int}>
     */
    private function posts(BrandProfile $brand, SocialAccount $page): Collection
    {
        $now = CarbonImmutable::now('UTC');

        return $this->snapshots
            ->execute($brand->workspace_id, [$this->accountKeys->for($page)], $now->subDays(self::LOOKBACK_DAYS), $now)
            ->select(['publication.provider_published_at', 'metric.engagement_count'])
            ->whereNotNull('metric.engagement_count')
            ->get()
            ->map(function (object $row) use ($brand): array {
                $publishedAt = CarbonImmutable::parse($row->provider_published_at, 'UTC')->setTimezone($brand->tz());

                return [
                    'bucket' => $this->bucket($publishedAt->dayOfWeek, $publishedAt->hour),
                    'engagements' => (int) $row->engagement_count,
                ];
            });
    }

    /** A weekday (0 = Sunday) and an hour: 20:00 owns everything from 20:00 to 20:59. */
    private function bucket(int $day, int $hour): string
    {
        return "{$day}-{$hour}";
    }

    /** @param  array{day: int|string, time: string}  $entry */
    private function bucketOfEntry(array $entry): string
    {
        $time = CarbonImmutable::createFromFormat('H:i', (string) data_get($entry, 'time'));

        return $this->bucket((int) data_get($entry, 'day'), $time->hour);
    }

    /**
     * @param  Collection<string, Collection<int, array{bucket: string, engagements: int}>>  $buckets
     * @param  Collection<int, string>  $scheduled
     * @return array{day: int, time: string}|null
     */
    private function bestUnscheduledBucket(Collection $buckets, Collection $scheduled, float $pageAverage): ?array
    {
        $best = $buckets
            ->except($scheduled->all())
            ->filter(fn (Collection $posts): bool => $posts->count() >= self::MIN_POSTS && $posts->avg('engagements') > $pageAverage)
            ->sortBy([
                fn (Collection $a, Collection $b): int => $b->avg('engagements') <=> $a->avg('engagements'),
                fn (Collection $a, Collection $b): int => $b->count() <=> $a->count(),
                fn (Collection $a, Collection $b): int => strnatcmp($a->first()['bucket'], $b->first()['bucket']),
            ])
            ->first();

        if ($best === null) {
            return null;
        }

        [$day, $hour] = sscanf($best->first()['bucket'], '%d-%d');

        return ['day' => $day, 'time' => sprintf('%02d:00', $hour)];
    }

    /**
     * @param  array{day: int|string, time: string}  $entry
     * @param  Collection<int, array{bucket: string, engagements: int}>  $posts
     * @param  array{day: int, time: string}|null  $best
     * @return array<string, mixed>
     */
    private function scoredRow(array $entry, Collection $posts, float $pageAverage, ?array $best): array
    {
        $average = (float) $posts->avg('engagements');
        $percent = $this->differencePercent($average, $pageAverage);

        $row = [
            ...$this->row($entry, $posts->count(), $this->state($percent)),
            'average_engagements' => round($average, 1),
            'difference_percent' => $percent,
        ];

        if ($percent <= self::WEAK_PERCENT) {
            $row['suggestion'] = $best;
        }

        return $row;
    }

    /** A difference too small to show as a whole percent is neither above nor below. */
    private function state(int $percent): string
    {
        if ($percent === 0) {
            return 'average';
        }

        if ($percent < 0) {
            return 'below';
        }

        return 'above';
    }

    /** A Page whose posts drew nothing at all has no difference to show. */
    private function differencePercent(float $average, float $pageAverage): int
    {
        if ($pageAverage === 0.0) {
            return 0;
        }

        return (int) round(($average - $pageAverage) / $pageAverage * 100);
    }

    /**
     * @param  array{day: int|string, time: string}  $entry
     * @return array{day: int, time: string, posts: int, average_engagements: null, difference_percent: null, state: string, suggestion: null}
     */
    private function row(array $entry, int $posts, string $state): array
    {
        return [
            'day' => (int) data_get($entry, 'day'),
            'time' => (string) data_get($entry, 'time'),
            'posts' => $posts,
            'average_engagements' => null,
            'difference_percent' => null,
            'state' => $state,
            'suggestion' => null,
        ];
    }
}
