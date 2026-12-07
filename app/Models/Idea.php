<?php

declare(strict_types=1);

namespace App\Models;

use App\Dto\MediaItem;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Idea\GenerationStatus;
use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory, HasUuids;

    public const int MAX_MEDIA = 10;

    public const int MAX_BATCH = 500;

    public const int EXCERPT_LENGTH = 300;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'idea_stage_id',
        'title',
        'body',
        'media',
        'position',
        'approval_status',
        'approval_channel_ids',
        'approval_requested_by',
        'approval_requested_at',
        'approval_decided_at',
        'approval_post_group_id',
        'approval_feedback',
        'approval_edited',
        'content_plan_source_id',
        'source_row_key',
        'planned_publish_at',
        'source_brief',
        'generation_status',
        'regeneration_count',
        'generation_error',
    ];

    protected function casts(): array
    {
        return [
            'media' => 'array',
            'position' => 'integer',
            'approval_status' => ApprovalStatus::class,
            'approval_channel_ids' => 'array',
            'approval_requested_at' => 'datetime',
            'approval_decided_at' => 'datetime',
            'approval_edited' => 'boolean',
            'planned_publish_at' => 'datetime',
            'source_brief' => 'array',
            'generation_status' => GenerationStatus::class,
            'regeneration_count' => 'integer',
        ];
    }

    /**
     * Get media items as a collection of MediaItem DTOs.
     *
     * @return Collection<int, MediaItem>
     */
    protected function mediaItems(): Attribute
    {
        return Attribute::make(
            get: fn () => collect($this->media ?? [])->map(fn (array $item) => MediaItem::fromArray($item)),
        );
    }

    /**
     * Only what a board card renders; the body is cut to the card excerpt length in SQL.
     *
     * @param  Builder<Idea>  $query
     */
    public function scopeForCards(Builder $query): void
    {
        $query->select(['id', 'workspace_id', 'idea_stage_id', 'title', 'media', 'position', 'created_at', 'approval_status', 'approval_feedback', 'approval_edited', 'approval_post_group_id'])
            ->selectRaw('SUBSTR(body, 1, ?) as body', [self::EXCERPT_LENGTH]);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvalRequester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approval_requested_by');
    }

    public function contentPlanSource(): BelongsTo
    {
        return $this->belongsTo(ContentPlanSource::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(IdeaStage::class, 'idea_stage_id');
    }

    public function ownedMedia(): HasMany
    {
        return $this->hasMany(Media::class, 'idea_id')->orderBy('order');
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(WorkspaceLabel::class);
    }

    /**
     * Posts created when the approver accepted this idea (one per channel, sharing a post group).
     *
     * @return HasMany<Post, $this>
     */
    public function approvalPosts(): HasMany
    {
        return $this->hasMany(Post::class, 'post_group_id', 'approval_post_group_id');
    }
}
