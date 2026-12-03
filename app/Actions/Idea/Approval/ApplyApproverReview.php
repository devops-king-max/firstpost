<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Models\Idea;

/**
 * Keeps what the approver wrote on the review page: their edits to the title and text
 * (flagged so the team sees the boss changed it) and their feedback.
 */
class ApplyApproverReview
{
    public static function execute(Idea $idea, ?string $title, ?string $body, ?string $feedback): void
    {
        $attributes = ['approval_feedback' => filled(trim((string) $feedback)) ? trim((string) $feedback) : null];

        if ($title !== null && trim($title) !== trim((string) $idea->title)) {
            $attributes['title'] = trim($title) !== '' ? trim($title) : null;
            $attributes['approval_edited'] = true;
        }

        if ($body !== null && self::normalize($body) !== self::normalize((string) $idea->body)) {
            $attributes['body'] = $body;
            $attributes['approval_edited'] = true;
        }

        $idea->update($attributes);
    }

    private static function normalize(string $text): string
    {
        return trim(str_replace("\r\n", "\n", $text));
    }
}
