<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Occasion;

use App\Models\BrandProfile;
use App\Models\PlanOccasion;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * The occasions of a brand in one month: its own, the workspace's and the built-in ones, by day.
 */
class ListMonthOccasions
{
    /**
     * @param  CarbonImmutable  $month  any day of the month
     * @param  string|null  $locale  language of the built-in names, else the app's
     * @return Collection<int, array{name: string, date: CarbonImmutable, note: string|null}>
     */
    public static function execute(BrandProfile $brand, CarbonImmutable $month, ?string $locale = null): Collection
    {
        $start = $month->startOfMonth();

        return ListBuiltInOccasions::forMonth($start, $locale)
            ->map(fn (array $occasion): array => [
                'name' => data_get($occasion, 'name'),
                'date' => data_get($occasion, 'date'),
                'note' => null,
            ])
            ->concat(self::saved($brand, $start))
            ->sortBy([['date', 'asc'], ['name', 'asc']])
            ->values();
    }

    /**
     * @return Collection<int, array{name: string, date: CarbonImmutable, note: string|null}>
     */
    private static function saved(BrandProfile $brand, CarbonImmutable $start): Collection
    {
        return PlanOccasion::query()
            ->where('workspace_id', $brand->workspace_id)
            ->where(fn (Builder $query) => $query->whereNull('brand_profile_id')->orWhere('brand_profile_id', $brand->id))
            ->where(fn (Builder $query) => $query
                ->where(fn (Builder $yearly) => $yearly->where('repeats_yearly', true)
                    ->whereMonth('date', $start->month)
                    ->whereYear('date', '<=', $start->year))
                ->orWhere(fn (Builder $once) => $once->where('repeats_yearly', false)
                    ->whereDate('date', '>=', $start->toDateString())
                    ->whereDate('date', '<=', $start->endOfMonth()->toDateString())))
            ->get()
            ->map(fn (PlanOccasion $occasion): array => [
                'name' => $occasion->name,
                // a 29 February that repeats falls on the 28th in other years
                'date' => $start->setDay(min($occasion->date->day, $start->daysInMonth)),
                'note' => $occasion->note,
            ])
            ->toBase();
    }
}
