<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\BrandProfile;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Reminds the planner, at the start of a month, to prepare the brand's ideas for the next month.
 */
class ContentPlanMonthReminder extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public BrandProfile $brand,
        public User $recipient,
        public string $month,
        public int $planned,
        public int $slots,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('content_plans.reminder.subject', ['brand' => $this->brand->name, 'month' => $this->monthLabel()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.content-plan-month-reminder',
            with: [
                'title' => __('content_plans.reminder.subject', ['brand' => $this->brand->name, 'month' => $this->monthLabel()]),
                'previewText' => __('content_plans.reminder.status', ['planned' => $this->planned, 'slots' => $this->slots]),
                'recipientName' => $this->recipient->name,
                'brandName' => $this->brand->name,
                'monthLabel' => $this->monthLabel(),
                'planned' => $this->planned,
                'slots' => $this->slots,
                'url' => route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => $this->month]),
            ],
        );
    }

    private function monthLabel(): string
    {
        [$year, $month] = explode('-', $this->month);

        return (int) $month.'/'.$year;
    }
}
