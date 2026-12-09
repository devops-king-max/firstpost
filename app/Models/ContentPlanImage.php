<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * One design image of a monthly plan: attached to a post, or waiting to be attached when no post matched it.
 */
class ContentPlanImage extends Model
{
    use HasUuids;

    protected $fillable = [
        'content_plan_id', 'content_plan_item_id', 'position', 'disk', 'path', 'original_name', 'relative_path',
        'mime_type', 'size', 'width', 'height',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ContentPlan::class, 'content_plan_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ContentPlanItem::class, 'content_plan_item_id');
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * The file goes with the row, unless another row still points at it.
     */
    public function delete(): bool
    {
        $deleted = (bool) parent::delete();

        if ($deleted && ! self::query()->where('disk', $this->disk)->where('path', $this->path)->exists()) {
            Storage::disk($this->disk)->delete($this->path);
        }

        return $deleted;
    }
}
