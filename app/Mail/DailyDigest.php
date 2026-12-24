<?php

declare(strict_types=1);

namespace App\Mail;

use App\Enums\SocialAccount\Platform;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Mail\RecipientTime;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyDigest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** The day is already marked as sent, so a delivery that fails is tried again here. */
    public int $tries = 3;

    public int $backoff = 60;

    /**
     * @param  array{count: int}|null  $approvals
     * @param  array{count: int, names: list<string>, canAct: bool}|null  $disconnected
     * @param  list<array{platform: Platform, name: string, times: list<CarbonImmutable>}>  $today
     * @param  list<array{platform: Platform, name: string, date: string|null}>  $runningOut
     */
    public function __construct(
        public Workspace $workspace,
        public User $recipient,
        public ?array $approvals,
        public ?array $disconnected,
        public int $failedCount,
        public int $missingImagesCount,
        public array $today,
        public array $runningOut,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.daily_digest.subject', ['workspace' => $this->workspace->name]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.daily-digest',
            with: [
                'title' => __('mail.daily_digest.title'),
                'previewText' => __('mail.daily_digest.preview', ['workspace' => $this->workspace->name]),
                'workspaceName' => $this->workspace->name,
                'approvals' => $this->approvals,
                'disconnected' => $this->disconnected,
                'failedCount' => $this->failedCount,
                'missingImagesCount' => $this->missingImagesCount,
                'hasThingsToFix' => $this->hasThingsToFix(),
                // not named like the properties: those would replace these formatted values in the view
                'todayChannels' => array_map(fn (array $channel): array => [
                    ...$channel,
                    'times' => array_map(fn (CarbonImmutable $at): string => RecipientTime::clock($at, $this->recipient), $channel['times']),
                ], $this->today),
                'runningOutChannels' => array_map(fn (array $channel): array => [
                    ...$channel,
                    // already a day of the recipient's zone, so it is only worded, never converted
                    'date' => transform($channel['date'], fn (string $date): string => CarbonImmutable::parse($date)->locale(app()->getLocale())->isoFormat('LL')),
                ], $this->runningOut),
                'approvalsUrl' => $this->link('approvals'),
                'overviewUrl' => $this->link('overview'),
                'calendarUrl' => $this->link('calendar'),
            ],
        );
    }

    private function link(string $destination): string
    {
        return route('app.workspace-links.show', [$this->workspace->id, $destination]);
    }

    private function hasThingsToFix(): bool
    {
        if ($this->disconnected !== null) {
            return true;
        }

        return $this->failedCount > 0 || $this->missingImagesCount > 0;
    }
}
