<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Actions\ContentPlan\Module\Review\SubmitContentPlanReview;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Validation\ValidationException;

/**
 * The approver's answers to content plan posts given in the inbox. They are recorded on the same review round the
 * email link answers, so both places always show the same thing.
 */
class DecidePlanPosts
{
    /**
     * @param  array<string, array{approved: bool, feedback: string|null}>  $answers  keyed by post id
     */
    public static function execute(Workspace $workspace, User $approver, array $answers): void
    {
        $waiting = ListPendingApprovals::planPosts($workspace, $approver)
            ->where('can_decide', true)
            ->filter(fn (array $entry): bool => array_key_exists($entry['item']->id, $answers));
        $decided = 0;

        foreach ($waiting->groupBy(fn (array $entry): string => $entry['review']->id) as $entries) {
            $decided += SubmitContentPlanReview::execute(
                $entries->first()['review'],
                array_intersect_key($answers, $entries->keyBy(fn (array $entry): string => $entry['item']->id)->all()),
            );
        }

        if ($decided < count($answers)) {
            throw ValidationException::withMessages(['plan' => __('posts.approvals.errors.not_pending')]);
        }
    }
}
