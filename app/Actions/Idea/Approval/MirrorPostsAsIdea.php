<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Actions\Idea\CreateIdea;
use App\Enums\Idea\ApprovalStatus;
use App\Models\Idea;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * A post sent for approval without going through an idea (composer, API, MCP, repurpose) gets a card on the
 * Create board, in "In Progress", so the board, the Approvals page and the calendar all tell the same story.
 * The card stands for the whole post group (one post per channel) and follows it until it is decided.
 */
class MirrorPostsAsIdea
{
    /**
     * @param  Collection<int, Post>  $posts
     */
    public static function execute(Collection $posts, User $requester): ?Idea
    {
        $first = $posts->first();
        $groupId = $first?->post_group_id;

        if ($first === null || $groupId === null) {
            return null;
        }

        $existing = Idea::query()
            ->where('workspace_id', $first->workspace_id)
            ->where('approval_post_group_id', $groupId)
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        $workspace = $first->workspace;
        $stageId = ResolveIdeaWorkflowStages::execute($workspace)['in_progress'];

        return Idea::query()->create([
            'workspace_id' => $workspace->id,
            'user_id' => $requester->id,
            'idea_stage_id' => $stageId,
            'title' => null,
            'body' => (string) $first->content,
            'media' => [],
            'position' => CreateIdea::nextPosition($workspace, $stageId),
            'approval_status' => ApprovalStatus::Pending,
            'approval_channel_ids' => $posts->pluck('social_account_id')->filter()->unique()->values()->all(),
            'approval_requested_by' => $requester->id,
            'approval_requested_at' => now(),
            'approval_post_group_id' => $groupId,
        ]);
    }
}
