<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A week row of a content plan: "TUẦN 1 · 07–13/12 · RA MẮT KÊNH — Giai đoạn 1".
 */
class ContentPlanWeek extends Model
{
    use HasUuids;

    protected $fillable = ['content_plan_id', 'position', 'label'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ContentPlan::class, 'content_plan_id');
    }

    /**
     * @return HasMany<ContentPlanItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ContentPlanItem::class, 'content_plan_week_id');
    }
}
