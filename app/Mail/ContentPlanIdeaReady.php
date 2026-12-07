<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Idea;
use App\Models\User;
use App\Support\ContentPlan\PlannedTime;
use App\Support\Mail\ApprovalEmailPost;
use App\Support\Mail\PostExcerpt;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells an approver that a content plan idea was written and drawn and waits in the Approvals inbox.
 * The decision itself is taken in the inbox, never from the email.
 */
class ContentPlanIdeaReady extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private const int EXCERPT_LENGTH = 280;

    public function __construct(
        public string $ideaId,
        public User $requester,
        public User $recipient,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('mail.idea_approval_requested.subject', ['name' => $this->requester->name]),
        );
    }

    public function content(): Content
    {
        $idea = Idea::query()->with(['workspace', 'contentPlanSource.socialAccount'])->find($this->ideaId);
        $workspaceName = (string) $idea?->workspace?->name;

        return new Content(
            view: 'mail.content-plan-idea-ready',
            with: [
                'title' => __('mail.idea_approval_requested.title'),
                'previewText' => __('mail.idea_approval_requested.preview', ['name' => $this->requester->name, 'workspace' => $workspaceName]),
                'requesterName' => $this->requester->name,
                'workspaceName' => $workspaceName,
                'ideaTitle' => (string) $idea?->title,
                'captionExcerpt' => PostExcerpt::from($idea?->body, self::EXCERPT_LENGTH),
                'imageUrl' => $this->imageUrl($idea),
                'channel' => (string) $idea?->contentPlanSource?->socialAccount?->accountDisplayName(),
                'plannedTime' => $this->plannedTime($idea),
                'url' => route('app.approvals.index', ['idea' => $this->ideaId]),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }

    private function imageUrl(?Idea $idea): ?string
    {
        $url = data_get($idea?->media, '0.url');

        if (blank($url)) {
            return null;
        }

        return (string) $url;
    }

    /**
     * The planned time in the recipient's zone, or null once it can no longer be kept.
     */
    private function plannedTime(?Idea $idea): ?string
    {
        if (! PlannedTime::isSchedulable($idea?->planned_publish_at)) {
            return null;
        }

        return ApprovalEmailPost::time($idea->planned_publish_at, $this->recipient);
    }
}
