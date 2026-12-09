<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Review;

use App\Enums\ContentPlan\ItemStatus;
use App\Mail\ContentPlanReviewSubmitted;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Support\ContentPlan\PlanMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Records the boss's answer to a review round: a ticked post is approved, any other becomes
 * "Cần sửa" with the boss's feedback. The person who sent the round is told by email.
 */
class SubmitContentPlanReview
{
    /**
     * @param  array<string, array{approved?: mixed, feedback?: mixed}>  $answers  keyed by post id
     */
    public static function execute(ContentPlanReview $review, array $answers): void
    {
        $results = [];

        foreach ($review->items as $snapshot) {
            $answer = $answers[$snapshot['id']] ?? [];
            $feedback = Str::limit(trim((string) ($answer['feedback'] ?? '')), 2000, '');

            $results[$snapshot['id']] = [
                'approved' => filter_var($answer['approved'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'feedback' => $feedback !== '' ? $feedback : null,
            ];
        }

        DB::transaction(function () use ($review, $results): void {
            $items = ContentPlanItem::query()->where('content_plan_id', $review->content_plan_id)->whereKey(array_keys($results))->get();

            foreach ($items as $item) {
                $result = $results[$item->id];

                $item->update([
                    'status' => $result['approved'] ? ItemStatus::Approved : ItemStatus::NeedsChanges,
                    'boss_approved' => $result['approved'],
                    'boss_feedback' => $result['feedback'],
                ]);
            }

            $review->update(['results' => $results, 'submitted_at' => now()]);
        });

        $recipient = $review->sender ?? $review->plan->brand->workspace?->owner;

        if ($recipient !== null) {
            PlanMail::send($recipient->email, new ContentPlanReviewSubmitted($review->id), $recipient->preferredLocale());
        }
    }
}
