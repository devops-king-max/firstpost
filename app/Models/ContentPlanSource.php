<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ContentPlanSourceFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Uri;

/**
 * One tab of a public Google Sheet holding a content plan, imported into the
 * workspace's ideas for one Facebook Page channel.
 */
class ContentPlanSource extends Model
{
    /** @use HasFactory<ContentPlanSourceFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'workspace_id',
        'social_account_id',
        'sheet_id',
        'gid',
        'name',
        'brand_context',
        'last_synced_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'last_synced_at' => 'datetime',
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
     * @return HasMany<Idea, $this>
     */
    public function ideas(): HasMany
    {
        return $this->hasMany(Idea::class);
    }

    /**
     * The tab as CSV through the gviz endpoint (the /export one answers with a redirect).
     */
    public function csvUrl(): string
    {
        $host = config('trypost.content_plan.google_sheets_url');

        return (string) Uri::of("{$host}/spreadsheets/d/{$this->sheet_id}/gviz/tq")
            ->withQuery(['tqx' => 'out:csv', 'gid' => $this->gid]);
    }
}
