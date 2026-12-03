<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One day of a Facebook Page's own insights (views, visits, follows...), read
 * from the Page insights edge rather than summed from its posts.
 */
class AnalyticsPageDailyInsight extends Model
{
    use HasUuids;

    protected $fillable = [
        'workspace_id',
        'social_account_id',
        'date',
        'metrics',
        'collected_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'immutable_date',
            'metrics' => 'array',
            'collected_at' => 'immutable_datetime',
        ];
    }

    public function socialAccount(): BelongsTo
    {
        return $this->belongsTo(SocialAccount::class);
    }

    public function metric(string $key): ?float
    {
        $value = data_get($this->metrics, $key);

        return is_numeric($value) ? (float) $value : null;
    }
}
