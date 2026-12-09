<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\BrandProfile;
use App\Models\ContentPlanReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Asks the boss to review a month of post ideas, with the posts laid out for a phone and a signed
 * link to the review page (no sign-in needed).
 */
class ContentPlanReviewRequested extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $reviewId) {}

    public function envelope(): Envelope
    {
        $review = $this->review();

        return new Envelope(subject: __('content_plans.review.mail_subject', [
            'brand' => $review->plan->brand->name,
            'month' => $review->plan->month->format('n/Y'),
            'round' => $review->round,
        ]));
    }

    public function content(): Content
    {
        $review = $this->review();
        $plan = $review->plan;
        $brand = $plan->brand;
        $month = $plan->month->format('n/Y');

        return new Content(
            view: 'mail.content-plan-review-requested',
            with: [
                'title' => $brand->name.' · '.$month,
                'previewText' => __('content_plans.review.mail_preview', ['count' => count($review->items)]),
                'heading' => __('content_plans.review.mail_heading', ['brand' => $brand->name, 'month' => $month]),
                'intro' => __($review->round > 1 ? 'content_plans.review.mail_intro_again' : 'content_plans.review.mail_intro', ['count' => count($review->items), 'round' => $review->round]),
                'posts' => collect($review->items)->map(fn (array $post): array => $post + [
                    'color' => self::pillarColor($brand, $post['pillar'] ?? null),
                ])->all(),
                'footnote' => __('content_plans.review.mail_footnote', ['date' => $review->expires_at->setTimezone($brand->tz())->format('d/m/Y')]),
                'buttonLabel' => __('content_plans.review.mail_button'),
                'url' => $review->url(),
            ],
        );
    }

    private function review(): ContentPlanReview
    {
        return ContentPlanReview::query()->with('plan.brand')->findOrFail($this->reviewId);
    }

    private static function pillarColor(BrandProfile $brand, ?string $code): string
    {
        $color = collect($brand->pillars ?? [])->firstWhere('code', $code)['color'] ?? null;

        return is_string($color) ? $color : '#eae8e5';
    }
}
