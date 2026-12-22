<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\URL;

/**
 * One round of the boss's review of a monthly plan: the posts sent (as they were when sent),
 * the signed link's expiry and the decision and feedback per post the boss answered so far.
 *
 * @property list<array<string, mixed>> $items
 * @property array<string, array{approved: bool, feedback: string|null}>|null $results
 */
class ContentPlanReview extends Model
{
    use HasUuids;

    protected $fillable = ['content_plan_id', 'round', 'approver_email', 'sent_by', 'sent_at', 'expires_at', 'submitted_at', 'items', 'results'];

    protected function casts(): array
    {
        return [
            'sent_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
            'submitted_at' => 'immutable_datetime',
            'items' => 'array',
            'results' => 'array',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ContentPlan::class, 'content_plan_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isLatest(): bool
    {
        return ! self::query()->where('content_plan_id', $this->content_plan_id)->where('round', '>', $this->round)->exists();
    }

    public function isOpen(): bool
    {
        return $this->submitted_at === null && ! $this->isExpired() && $this->isLatest();
    }

    /**
     * The posts of the round the boss has not answered yet.
     *
     * @return list<string>
     */
    public function unansweredItemIds(): array
    {
        return collect($this->items)->pluck('id')->diff(array_keys($this->results ?? []))->values()->all();
    }

    /**
     * How many posts still wait for an answer; one deleted from the plan since does not.
     */
    public function unansweredCount(): int
    {
        return ContentPlanItem::query()->whereKey($this->unansweredItemIds())->count();
    }

    /**
     * Whether the round was sent to this person.
     */
    public function isFor(User $user): bool
    {
        return strcasecmp((string) $this->approver_email, (string) $user->email) === 0;
    }

    /**
     * The last round of each month's plan, while it still has posts to answer.
     *
     * @param  Builder<ContentPlanReview>  $query
     */
    public function scopeAwaitingAnswers(Builder $query): void
    {
        $query->whereNull('submitted_at')->whereNotExists(fn (QueryBuilder $newer): QueryBuilder => $newer
            ->from('content_plan_reviews as newer_reviews')
            ->whereColumn('newer_reviews.content_plan_id', 'content_plan_reviews.content_plan_id')
            ->whereColumn('newer_reviews.round', '>', 'content_plan_reviews.round'));
    }

    /**
     * Signed without an expiry of its own: the page itself says when the round has expired,
     * instead of a bare "invalid signature" error.
     */
    public function url(): string
    {
        return URL::signedRoute('content-plan-review.show', ['review' => $this->id]);
    }

    public function submitUrl(): string
    {
        return URL::signedRoute('content-plan-review.submit', ['review' => $this->id]);
    }

    /**
     * @return 'waiting'|'answered'|'expired'|'replaced'
     */
    public function state(): string
    {
        return match (true) {
            $this->submitted_at !== null => 'answered',
            ! $this->isLatest() => 'replaced',
            $this->isExpired() => 'expired',
            default => 'waiting',
        };
    }
}
