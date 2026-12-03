<?php

declare(strict_types=1);

namespace App\Mail;

use App\Dto\MediaItem;
use App\Models\Idea;
use App\Models\SocialAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class IdeaApprovalRequested extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public const int LINK_DAYS = 14;

    public const int MAX_IMAGES = 4;

    public function __construct(
        public string $ideaId,
        public string $requesterName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.idea_approval_requested.subject', ['name' => $this->requesterName]),
        );
    }

    public function content(): Content
    {
        $idea = Idea::query()->with('workspace')->findOrFail($this->ideaId);
        $workspaceName = (string) $idea->workspace?->name;
        $media = $idea->mediaItems;

        return new Content(
            view: 'mail.idea-approval-requested',
            with: [
                'title' => __('mail.idea_approval_requested.title'),
                'previewText' => __('mail.idea_approval_requested.preview', ['name' => $this->requesterName, 'workspace' => $workspaceName]),
                'requesterName' => $this->requesterName,
                'workspaceName' => $workspaceName,
                'ideaTitle' => trim((string) $idea->title),
                'ideaBody' => trim((string) $idea->body),
                'images' => $media->filter(fn (MediaItem $item): bool => $item->isImage())
                    ->take(self::MAX_IMAGES)
                    ->map(fn (MediaItem $item): string => (string) $item->url)
                    ->values()
                    ->all(),
                'videoCount' => $media->filter(fn (MediaItem $item): bool => $item->isVideo())->count(),
                'channelNames' => self::channelNames($idea),
                'approveUrl' => self::decisionUrl($idea, 'approve'),
                'rejectUrl' => self::decisionUrl($idea, 'reject'),
            ],
        );
    }

    public static function channelNames(Idea $idea): string
    {
        return SocialAccount::query()
            ->whereIn('id', $idea->approval_channel_ids ?? [])
            ->get()
            ->map(fn (SocialAccount $channel): string => $channel->accountDisplayName().' ('.$channel->platform->label().')')
            ->join(', ');
    }

    public static function decisionUrl(Idea $idea, string $decision): string
    {
        return URL::temporarySignedRoute(
            'ideas.approval.show',
            now()->addDays(self::LINK_DAYS),
            ['idea' => $idea->id, 'decision' => $decision, 'requested' => $idea->approval_requested_at?->getTimestamp()],
        );
    }
}
