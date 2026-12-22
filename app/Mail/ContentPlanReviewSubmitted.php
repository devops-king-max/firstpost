<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\ContentPlanReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the planner the boss answered a review round: how many posts were approved and the
 * feedback on the others.
 */
class ContentPlanReviewSubmitted extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $reviewId) {}

    public function envelope(): Envelope
    {
        [$review, $approved] = $this->summary();

        return new Envelope(subject: __('content_plans.review.done_subject', [
            'brand' => $review->plan->brand->name,
            'approved' => $approved,
            'total' => count($review->items),
        ]));
    }

    public function content(): Content
    {
        [$review, $approved] = $this->summary();
        $plan = $review->plan;
        $results = $review->results ?? [];

        return new Content(
            view: 'mail.content-plan-review-submitted',
            with: [
                'title' => $plan->brand->name,
                'previewText' => __('content_plans.review.done_intro', ['approved' => $approved, 'total' => count($review->items), 'round' => $review->round]),
                'heading' => __('content_plans.review.done_heading', ['month' => $plan->month->format('n/Y')]),
                'intro' => __('content_plans.review.done_intro', ['approved' => $approved, 'total' => count($review->items), 'round' => $review->round]),
                'changes' => collect($review->items)
                    ->filter(fn (array $post): bool => data_get($results, "{$post['id']}.approved") === false)
                    ->map(fn (array $post): array => ['code' => $post['code'], 'hook' => $post['hook'], 'feedback' => $results[$post['id']]['feedback'] ?? null])
                    ->values()
                    ->all(),
                'buttonLabel' => __('content_plans.review.done_button'),
                'url' => route('app.content-plans.index', ['brand' => $plan->brand_profile_id, 'month' => $plan->month->format('Y-m')]),
            ],
        );
    }

    /**
     * @return array{0: ContentPlanReview, 1: int}
     */
    private function summary(): array
    {
        $review = ContentPlanReview::query()->with('plan.brand')->findOrFail($this->reviewId);
        $approved = collect($review->results ?? [])->where('approved', true)->count();

        return [$review, $approved];
    }
}
