<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * One design image of a workspace: attached to a post (and so to its monthly plan), or waiting to be attached when no post matched it.
 */
class ContentPlanImage extends Model
{
    use HasUuids;

    protected $fillable = [
        'workspace_id', 'content_plan_id', 'content_plan_item_id', 'position', 'disk', 'path', 'original_name', 'relative_path',
        'mime_type', 'size', 'width', 'height',
    ];

    /**
     * An image created on a plan or a post belongs to that plan's workspace without saying so.
     */
    protected static function booted(): void
    {
        static::creating(function (self $image): void {
            if ($image->workspace_id === null && $image->content_plan_id !== null) {
                $image->workspace_id = ContentPlan::query()->whereKey($image->content_plan_id)->value('workspace_id');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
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
