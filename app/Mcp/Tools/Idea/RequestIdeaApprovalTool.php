<?php

declare(strict_types=1);

namespace App\Mcp\Tools\Idea;

use App\Actions\Idea\Approval\RequestIdeaApproval;
use App\Http\Resources\Api\IdeaResource;
use App\Mcp\Concerns\AuthorizesMcpTool;
use App\Mcp\Concerns\FindsIdeaRecords;
use App\Models\Workspace;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsOpenWorld(true)]
#[Description('Send an idea to the workspace approver (the boss) in the Approvals page, choosing the channels it should go out on (ids from list-social-accounts-tool; each needs a posting schedule). Nothing is published until the approver approves; on approval the idea is queued on those channels at their next free slot. Read the idea again to follow approval_status (pending, approved, rejected) and its posts.')]
class RequestIdeaApprovalTool extends Tool
{
    use AuthorizesMcpTool;
    use FindsIdeaRecords;

    public function handle(Request $request): Response|ResponseFactory
    {
        $workspace = $this->currentWorkspace($request);

        if (! $workspace instanceof Workspace) {
            return $workspace;
        }

        $idea = $this->findIdea($request);

        if (! $idea) {
            return Response::error('Idea not found.');
        }

        $denied = $this->denyUnlessCan($request, 'update', $idea);

        if ($denied !== null) {
            return $denied;
        }

        $validated = $request->validate([
            'channel_ids' => ['required', 'array', 'min:1'],
            'channel_ids.*' => ['required', 'string'],
        ]);

        try {
            RequestIdeaApproval::execute($idea, $request->user(), array_values($validated['channel_ids']));
        } catch (ValidationException $e) {
            return Response::error(collect($e->errors())->flatten()->join(' '));
        }

        return Response::structured((new IdeaResource($idea->fresh()->load(['labels', 'approvalPosts.socialAccount'])))->resolve());
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'idea_id' => $schema->string()->required()->description('The idea ID.'),
            'channel_ids' => $schema->array()->items($schema->string())->required()->description('Channel (social account) IDs the idea should be posted on once approved.'),
        ];
    }
}
