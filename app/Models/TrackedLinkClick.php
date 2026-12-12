<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrackedLinkClick extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['tracked_link_id', 'source', 'referrer_host', 'clicked_at'];

    protected function casts(): array
    {
        return ['clicked_at' => 'immutable_datetime'];
    }

    public function link(): BelongsTo
    {
        return $this->belongsTo(TrackedLink::class, 'tracked_link_id');
    }
}
