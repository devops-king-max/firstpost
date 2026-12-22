<?php

declare(strict_types=1);

namespace App\Actions\Approval;

use App\Models\Idea;
use App\Models\Post;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

/**
 * Approves several things from the inbox. One that cannot be approved never stops the others.
 */
class ApproveSelected
{
    /**
     * @param  list<array{kind: string, id: string, title?: string|null, body?: string|null, feedback?: string|null}>  $items
     * @return array<string, string> the reason of each one not approved, keyed like the inbox ("post-<id>")
     */
    public static function execute(Workspace $workspace, User $approver, array $items): array
    {
        $errors = [];

        foreach ($items as $item) {
            try {
                self::approve($workspace, $approver, $item);
            } catch (ValidationException $exception) {
                $errors["{$item['kind']}-{$item['id']}"] = (string) Arr::first(Arr::flatten($exception->errors()));
            }
        }

        return $errors;
    }

    /**
     * @param  array{kind: string, id: string, title?: string|null, body?: string|null, feedback?: string|null}  $item
     */
    private static function approve(Workspace $workspace, User $approver, array $item): void
    {
        $id = $item['id'];
        $feedback = data_get($item, 'feedback');

        if ($item['kind'] === 'plan') {
            DecidePlanPosts::execute($workspace, $approver, [$id => ['approved' => true, 'feedback' => $feedback]]);

            return;
        }

        $model = match ($item['kind']) {
            'idea' => Idea::query()->where('workspace_id', $workspace->id)->find($id),
            'post' => Post::query()->where('workspace_id', $workspace->id)->find($id),
        };

        // someone else's approver gets the same answer as for a request that is gone
        if ($model === null || ! $workspace->isApprover($approver)) {
            throw ValidationException::withMessages(['item' => __('posts.approvals.errors.not_pending')]);
        }

        if ($model instanceof Idea) {
            DecideIdea::execute($model, true, ['title' => data_get($item, 'title'), 'body' => data_get($item, 'body'), 'feedback' => $feedback]);

            return;
        }

        DecidePost::execute($model, $approver, true, ['content' => data_get($item, 'body'), 'feedback' => $feedback]);
    }
}
