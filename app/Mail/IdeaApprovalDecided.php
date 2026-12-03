<?php

declare(strict_types=1);

namespace App\Mail;

use App\Enums\Idea\ApprovalStatus;
use App\Models\Idea;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells whoever sent the idea what the approver decided, with their feedback and
 * whether they edited the text.
 */
class IdeaApprovalDecided extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public string $ideaId) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __($this->key('subject'), ['title' => $this->ideaTitle()]));
    }

    public function content(): Content
    {
        $idea = $this->idea();
        $post = $idea?->approval_post_group_id
            ? Post::query()->with('socialAccount')->where('post_group_id', $idea->approval_post_group_id)->orderBy('scheduled_at')->first()
            : null;

        return new Content(
            view: 'mail.idea-approval-decided',
            with: [
                'title' => __($this->key('heading')),
                'previewText' => __($this->key('heading')),
                'heading' => __($this->key('heading')),
                'intro' => __($this->key('body'), ['title' => $this->ideaTitle()]),
                'approved' => $idea?->approval_status === ApprovalStatus::Approved,
                'feedback' => (string) $idea?->approval_feedback,
                'edited' => (bool) $idea?->approval_edited,
                'scheduledAt' => self::time($post),
                'url' => $idea ? route('app.create.ideas.show', $idea) : route('app.create.ideas.index'),
            ],
        );
    }

    private function idea(): ?Idea
    {
        return Idea::query()->find($this->ideaId);
    }

    private function ideaTitle(): string
    {
        $idea = $this->idea();

        return (string) ($idea?->title ?: str($idea?->body ?? '')->limit(60));
    }

    private function key(string $suffix): string
    {
        $state = $this->idea()?->approval_status === ApprovalStatus::Approved ? 'approved' : 'changes';

        return "mail.idea_approval_decided.{$state}.{$suffix}";
    }

    private static function time(?Post $post): ?string
    {
        if ($post?->scheduled_at === null) {
            return null;
        }

        $timezone = $post->socialAccount?->timezone ?? config('app.timezone');

        return $post->scheduled_at->copy()->setTimezone($timezone)->format('H:i d/m/Y').' ('.$timezone.')';
    }
}
