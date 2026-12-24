<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PlanOccasionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A dated occasion the content plan should know about, of one brand or (without a brand) of the whole workspace.
 */
class PlanOccasion extends Model
{
    /** @use HasFactory<PlanOccasionFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['workspace_id', 'brand_profile_id', 'name', 'date', 'repeats_yearly', 'note'];

    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
            'repeats_yearly' => 'boolean',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandProfile::class, 'brand_profile_id');
    }
}
