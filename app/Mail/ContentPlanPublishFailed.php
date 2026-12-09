<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\ContentPlanItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the person who scheduled a post that it could not be published after every try, and why.
 */
class ContentPlanPublishFailed extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $itemId) {}

    public function envelope(): Envelope
    {
        $item = $this->item();

        return new Envelope(subject: __('content_plans.publish.mail_subject', ['brand' => $item->plan->brand->name, 'code' => $item->code]));
    }

    public function content(): Content
    {
        $item = $this->item();
        $plan = $item->plan;

        return new Content(
            view: 'mail.content-plan-review-submitted',
            with: [
                'title' => $plan->brand->name,
                'previewText' => __('content_plans.publish.mail_intro', ['code' => $item->code, 'attempts' => $item->publish_attempts]),
                'heading' => __('content_plans.publish.mail_heading', ['code' => $item->code]),
                'intro' => __('content_plans.publish.mail_intro', ['code' => $item->code, 'attempts' => $item->publish_attempts]),
                'changes' => [['code' => $item->code, 'hook' => $item->hook, 'feedback' => $item->publish_error]],
                'buttonLabel' => __('content_plans.publish.mail_button'),
                'url' => route('app.content-plans.index', ['brand' => $plan->brand_profile_id, 'month' => $plan->month->format('Y-m')]),
            ],
        );
    }

    private function item(): ContentPlanItem
    {
        return ContentPlanItem::query()->with('plan.brand')->findOrFail($this->itemId);
    }
}
