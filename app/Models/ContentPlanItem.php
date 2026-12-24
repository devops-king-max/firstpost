<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContentPlan\ItemStatus;
use App\Observers\ContentPlanItemObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One planned post of a monthly content plan, with every column of the planning sheet.
 */
#[ObservedBy([ContentPlanItemObserver::class])]
class ContentPlanItem extends Model
{
    use HasUuids;

    /** The sheet columns the team edits by hand, in sheet order. The boss columns are not among them. */
    public const array EDITABLE = [
        'code', 'publish_at', 'pillar', 'status', 'angle', 'hook', 'image_text', 'caption_points', 'cta',
        'why_now', 'notes', 'post_url',
    ];

    protected $fillable = [
        'content_plan_id', 'content_plan_week_id', 'position', 'code', 'publish_at', 'pillar', 'status', 'angle',
        'hook', 'image_text', 'caption_points', 'cta', 'why_now', 'notes', 'post_url', 'boss_approved',
        'boss_feedback', 'caption', 'hashtags', 'media', 'post_group_id', 'post_id', 'source_publication_id', 'keep_off_calendar', 'scheduled_by', 'publish_attempts',
        'next_attempt_at', 'publishing_at', 'published_at', 'publish_error',
    ];

    protected function casts(): array
    {
        return [
            'publish_at' => 'immutable_datetime',
            'status' => ItemStatus::class,
            'boss_approved' => 'boolean',
            'keep_off_calendar' => 'boolean',
            'next_attempt_at' => 'immutable_datetime',
            'publishing_at' => 'immutable_datetime',
            'published_at' => 'immutable_datetime',
            'media' => 'array',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ContentPlan::class, 'content_plan_id');
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /** The post that did well which this idea refreshes. */
    public function sourcePublication(): BelongsTo
    {
        return $this->belongsTo(AnalyticsPublication::class, 'source_publication_id');
    }

    public function week(): BelongsTo
    {
        return $this->belongsTo(ContentPlanWeek::class, 'content_plan_week_id');
    }

    /**
     * @return HasMany<ContentPlanCaption, $this>
     */
    public function captions(): HasMany
    {
        return $this->hasMany(ContentPlanCaption::class)->orderByDesc('version');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    /**
     * The design images, in the order they will be posted.
     *
     * @return HasMany<ContentPlanImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ContentPlanImage::class)->orderBy('position');
    }

    /**
     * Approved → written once it has a caption → has images once it also has images, and back when one is taken away.
     * Posts not approved yet, scheduled or published keep their status.
     */
    public function syncProgress(): void
    {
        if (! in_array($this->status, [ItemStatus::Approved, ItemStatus::Written, ItemStatus::HasMedia], true)) {
            return;
        }

        $status = match (true) {
            blank($this->caption) => ItemStatus::Approved,
            $this->images()->exists() => ItemStatus::HasMedia,
            default => ItemStatus::Written,
        };

        if ($status !== $this->status) {
            $this->update(['status' => $status]);
        }
    }
}
