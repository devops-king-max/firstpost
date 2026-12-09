<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One brand's content plan for one month: its week rows and its posts (P01, P02…).
 */
class ContentPlan extends Model
{
    use HasUuids;

    public const string AI_GENERATING = 'generating';

    public const string AI_FAILED = 'failed';

    protected $fillable = ['workspace_id', 'brand_profile_id', 'month', 'title', 'ai_status', 'ai_error', 'ai_requested_at', 'reminded_at',
        'writing_status', 'writing_error', 'writing_requested_at'];

    protected function casts(): array
    {
        return [
            'month' => 'immutable_date',
            'ai_requested_at' => 'immutable_datetime',
            'writing_requested_at' => 'immutable_datetime',
            'reminded_at' => 'immutable_datetime',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandProfile::class, 'brand_profile_id');
    }

    /**
     * @return HasMany<ContentPlanWeek, $this>
     */
    public function weeks(): HasMany
    {
        return $this->hasMany(ContentPlanWeek::class)->orderBy('position');
    }

    /**
     * @return HasMany<ContentPlanItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ContentPlanItem::class)->orderBy('position');
    }

    /**
     * Images uploaded with a folder that matched no post, waiting to be attached by hand.
     *
     * @return HasMany<ContentPlanImage, $this>
     */
    public function looseImages(): HasMany
    {
        return $this->hasMany(ContentPlanImage::class)->whereNull('content_plan_item_id')->orderBy('position')->orderBy('created_at');
    }

    /**
     * The next free post code of the plan: P01, P02…
     */
    public function nextCode(): string
    {
        $highest = $this->items()->pluck('code')
            ->map(fn (string $code): int => (int) preg_replace('/\D/', '', $code))
            ->max() ?? 0;

        return sprintf('P%02d', $highest + 1);
    }

    /**
     * @return HasMany<ContentPlanReview, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(ContentPlanReview::class)->orderBy('round');
    }
}
