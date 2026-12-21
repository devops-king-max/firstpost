<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A brand the team writes for (one Facebook Page), with what the AI must know to plan and write its posts.
 */
class BrandProfile extends Model
{
    use HasUuids;

    /** The pillar colours of the sheets: C1 blue, C2 purple, C3 green, C4 orange, C5 red. */
    public const array PILLAR_COLORS = ['#DBEAFE', '#EDE9FE', '#DCFCE7', '#FFEDD5', '#FEE2E2', '#FEF9C3', '#E0F2FE'];

    protected $fillable = [
        'workspace_id', 'social_account_id', 'name', 'description', 'services', 'audience', 'pillars', 'tone',
        'taboos', 'hotline', 'website', 'contact_email', 'address', 'signature_style', 'hashtags', 'default_schedule', 'approver_email', 'sheet_url', 'timezone',
    ];

    /**
     * The database removes a brand's plans with it, and their images with those, so the files go first.
     */
    protected static function booted(): void
    {
        static::deleting(fn (self $brand) => ContentPlanImage::deleteWithFiles(
            ContentPlanImage::query()->whereIn('content_plan_id', ContentPlan::query()->where('brand_profile_id', $brand->id)->select('id'))
        ));
    }

    protected function casts(): array
    {
        return [
            'pillars' => 'array',
            'default_schedule' => 'array',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function socialAccount(): BelongsTo
    {
        return $this->belongsTo(SocialAccount::class);
    }

    /**
     * @return HasMany<ContentPlan, $this>
     */
    public function contentPlans(): HasMany
    {
        return $this->hasMany(ContentPlan::class);
    }

    public function tz(): string
    {
        return $this->timezone ?: 'Asia/Ho_Chi_Minh';
    }
}
