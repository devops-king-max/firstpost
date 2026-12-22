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
 * Records the boss's answers to a review round: a ticked post is approved, one with feedback and no tick becomes
 * "Cần sửa", and one with neither was not looked at yet, so it keeps waiting. The round closes once every post of it
 * is answered. The person who sent the round is told by email when there is something to change or the round closes.
 */
class SubmitContentPlanReview
{
    public const int FEEDBACK_MAX = 2000;

    /**
     * @param  array<string, array{approved?: mixed, feedback?: mixed}>  $answers  keyed by post id
     * @return int how many posts this answer decided
     */
    public static function execute(ContentPlanReview $review, array $answers): int
    {
        $decided = self::decisions($answers);

        [$recorded, $closed] = DB::transaction(function () use ($review, $decided): array {
            // the email page and the inbox may answer the same round at once: each builds on what the other recorded
            $locked = ContentPlanReview::query()->whereKey($review->id)->lockForUpdate()->firstOrFail();
            $results = $locked->results ?? [];
            $items = ContentPlanItem::query()
                ->where('content_plan_id', $locked->content_plan_id)
                ->whereKey(array_column($locked->items, 'id'))
                ->get();
            $unanswered = $items->reject(fn (ContentPlanItem $item): bool => array_key_exists($item->id, $results));
            $recorded = array_intersect_key($decided, $unanswered->keyBy('id')->all());

            foreach ($unanswered as $item) {
                if (! array_key_exists($item->id, $recorded)) {
                    continue;
                }

                $result = $recorded[$item->id];

                $item->update([
                    'status' => $result['approved'] ? ItemStatus::Approved : ItemStatus::NeedsChanges,
                    'boss_approved' => $result['approved'],
                    'boss_feedback' => $result['feedback'],
                ]);
            }

            $closed = $locked->submitted_at === null && $recorded !== [] && count($recorded) === $unanswered->count();
            $locked->update([
                'results' => [...$results, ...$recorded],
                'submitted_at' => $closed ? now() : $locked->submitted_at,
            ]);

            return [$recorded, $closed];
        });

        $review->refresh();

        if ($closed || in_array(false, array_column($recorded, 'approved'), true)) {
            self::tellSender($review);
        }

        return count($recorded);
    }

    /**
     * The posts the boss decided on: a post with neither a tick nor feedback is left out.
     *
     * @param  array<string, array{approved?: mixed, feedback?: mixed}>  $answers
     * @return array<string, array{approved: bool, feedback: string|null}>
     */
    private static function decisions(array $answers): array
    {
        $decided = [];

        foreach ($answers as $id => $answer) {
            $approved = filter_var(data_get($answer, 'approved', false), FILTER_VALIDATE_BOOLEAN);
            $feedback = Str::limit(trim((string) data_get($answer, 'feedback', '')), self::FEEDBACK_MAX, '');

            if ($approved || filled($feedback)) {
                $decided[$id] = ['approved' => $approved, 'feedback' => filled($feedback) ? $feedback : null];
            }
        }

        return $decided;
    }

    private static function tellSender(ContentPlanReview $review): void
    {
        $recipient = $review->sender ?? $review->plan->brand->workspace?->owner;

        if ($recipient !== null) {
            PlanMail::send($recipient->email, new ContentPlanReviewSubmitted($review->id), $recipient->preferredLocale());
        }
    }
}
