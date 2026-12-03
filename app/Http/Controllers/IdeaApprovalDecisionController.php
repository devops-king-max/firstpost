<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Idea\Approval\ApplyApproverReview;
use App\Actions\Idea\Approval\ApproveIdea;
use App\Actions\Idea\Approval\RejectIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Mail\IdeaApprovalDecided;
use App\Mail\IdeaApprovalRequested;
use App\Models\Idea;
use App\Models\Post;
use App\Support\AiPromptRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * The approver's review page, reached from the signed links in the email. They can edit the
 * text, leave feedback, then approve (the post is scheduled) or send it back for changes.
 * Only the POST changes anything, so link scanners in mail clients cannot decide by visiting.
 */
class IdeaApprovalDecisionController extends Controller
{
    public const int FEEDBACK_MAX = 5000;

    public function show(Request $request, Idea $idea, string $decision): View
    {
        return $this->page($request, $idea, $decision);
    }

    public function decide(Request $request, Idea $idea, string $decision): View
    {
        $this->useRequesterLocale($idea);

        if (! $this->isCurrentRequest($request, $idea) || $idea->approval_status !== ApprovalStatus::Pending) {
            return $this->page($request, $idea, $decision, __('mail.idea_approval_decision.already'));
        }

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:'.AiPromptRules::PROMPT_MAX_LENGTH],
            'feedback' => [$decision === 'reject' ? 'required' : 'nullable', 'string', 'max:'.self::FEEDBACK_MAX],
        ], [
            'feedback.required' => __('mail.idea_approval_decision.feedback_required'),
        ]);

        // Edits are kept even if scheduling fails below, so the approver never loses them.
        ApplyApproverReview::execute($idea, $validated['title'] ?? null, $validated['body'] ?? null, $validated['feedback'] ?? null);

        try {
            if ($decision === 'approve') {
                $posts = ApproveIdea::execute($idea->refresh());
                $this->notifyRequester($idea);

                return $this->page($request, $idea->refresh(), $decision, self::scheduledMessage($posts->first()), true);
            }

            RejectIdea::execute($idea);
            $this->notifyRequester($idea);

            return $this->page($request, $idea->refresh(), $decision, __('mail.idea_approval_decision.rejected'), true);
        } catch (ValidationException $exception) {
            return $this->page($request, $idea->refresh(), $decision, __('mail.idea_approval_decision.failed', [
                'message' => collect($exception->errors())->flatten()->first() ?? $exception->getMessage(),
            ]));
        }
    }

    private function page(Request $request, Idea $idea, string $decision, ?string $message = null, bool $success = false): View
    {
        $this->useRequesterLocale($idea);

        $current = $this->isCurrentRequest($request, $idea);
        $open = $current && $idea->approval_status === ApprovalStatus::Pending;

        return view('ideas.approval-decision', [
            'idea' => $idea,
            'decision' => $decision,
            'open' => $open,
            'message' => $message ?? ($open ? null : __('mail.idea_approval_decision.already')),
            'success' => $success,
            'channels' => IdeaApprovalRequested::channelNames($idea),
            'images' => $idea->mediaItems->filter->isImage()->map->url->values()->all(),
            'approveUrl' => $current ? IdeaApprovalRequested::decisionUrl($idea, 'approve') : null,
            'rejectUrl' => $current ? IdeaApprovalRequested::decisionUrl($idea, 'reject') : null,
            'feedbackMax' => self::FEEDBACK_MAX,
        ]);
    }

    private function notifyRequester(Idea $idea): void
    {
        $requester = $idea->approvalRequester ?? $idea->user;

        if ($requester === null || blank($requester->email)) {
            return;
        }

        Mail::to($requester)
            ->locale($requester->locale?->value ?? app()->getLocale())
            ->queue(new IdeaApprovalDecided($idea->id));
    }

    private function useRequesterLocale(Idea $idea): void
    {
        $locale = ($idea->approvalRequester ?? $idea->user)?->locale?->value;

        if ($locale !== null) {
            app()->setLocale($locale);
        }
    }

    /**
     * A link from an older request (the idea was sent again since) no longer decides anything.
     */
    private function isCurrentRequest(Request $request, Idea $idea): bool
    {
        return (string) $request->query('requested') === (string) $idea->approval_requested_at?->getTimestamp();
    }

    private static function scheduledMessage(?Post $post): string
    {
        if ($post?->scheduled_at === null) {
            return __('mail.idea_approval_decision.approved_no_time');
        }

        $timezone = $post->socialAccount?->timezone ?? config('app.timezone');

        return __('mail.idea_approval_decision.approved', [
            'time' => $post->scheduled_at->copy()->setTimezone($timezone)->format('H:i d/m/Y').' ('.$timezone.')',
        ]);
    }
}
