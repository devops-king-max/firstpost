<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A short link that stands in for a destination URL inside a published post, so
 * every click can be counted and its source (feed, Messenger, copied link...)
 * told apart.
 */
class TrackedLink extends Model
{
    use HasUuids;

    protected $fillable = ['workspace_id', 'social_account_id', 'post_id', 'code', 'destination_url'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(TrackedLinkClick::class);
    }

    public function url(): string
    {
        return rtrim((string) config('trypost.link_tracking.base_url'), '/').'/l/'.$this->code;
    }
}
