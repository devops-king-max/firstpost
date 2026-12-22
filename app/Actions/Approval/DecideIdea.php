<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Actions\Idea\Approval\ApplyApproverReview;
use App\Actions\Idea\Approval\ApproveIdea;
use App\Actions\Idea\Approval\RejectIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Models\Idea;
use Illuminate\Validation\ValidationException;

/**
 * The approver's answer to an idea, with their edits.
 */
class DecideIdea
{
    /**
     * @param  array{title?: string|null, body?: string|null, feedback?: string|null}  $review
     */
    public static function execute(Idea $idea, bool $approved, array $review): void
    {
        if ($idea->approval_status !== ApprovalStatus::Pending) {
            throw ValidationException::withMessages(['idea' => __('create.ideas.approval.errors.not_pending')]);
        }

        // The boss's edits are kept even if scheduling fails below.
        ApplyApproverReview::execute($idea, data_get($review, 'title'), data_get($review, 'body'), data_get($review, 'feedback'));

        if ($approved) {
            ApproveIdea::execute($idea->refresh());

            return;
        }

        RejectIdea::execute($idea);
    }
}
