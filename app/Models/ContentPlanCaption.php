<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One saved version of a post's Facebook caption, written by the AI or by hand.
 */
class ContentPlanCaption extends Model
{
    use HasUuids;

    public const string SOURCE_AI = 'ai';

    public const string SOURCE_MANUAL = 'manual';

    protected $fillable = ['content_plan_item_id', 'version', 'caption', 'hashtags', 'source', 'guidance', 'created_by'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(ContentPlanItem::class, 'content_plan_item_id');
    }
}
