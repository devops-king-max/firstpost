<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Idea\Approval\ApplyApproverReview;
use App\Actions\Idea\Approval\ApproveIdea;
use App\Actions\Idea\Approval\RejectIdea;
use App\Actions\Post\Approval\ApprovePost;
use App\Actions\Post\Approval\RejectPost;
use App\Dto\MediaItem;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\Workspace;
use App\Support\AiPromptRules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The approval inbox. The approver (the boss) reviews what is waiting: edits the text, leaves feedback,
 * then approves or sends it back. Everyone else only sees the outcome and the feedback on their own work.
 */
class ApprovalController extends Controller
{
    public const int FEEDBACK_MAX = 5000;

    private const int LIMIT = 50;

    public function index(Request $request): Response
    {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        $isApprover = $workspace->isApprover($user);

        $ideas = Idea::query()
            ->where('workspace_id', $workspace->id)
            ->whereNotNull('approval_status')
            ->when(! $isApprover, fn ($query) => $query->where('approval_requested_by', $user->id))
            ->with(['approvalRequester:id,name', 'approvalPosts.socialAccount'])
            ->orderByDesc('approval_requested_at')
            ->limit(self::LIMIT)
            ->get();

        $posts = Post::query()
            ->where('workspace_id', $workspace->id)
            ->whereNotNull('approval_requested_at')
            // A post that has a card on the Create board is shown through that card.
            ->where(fn ($query) => $query->whereNull('post_group_id')->orWhereNotIn(
                'post_group_id',
                Idea::query()->where('workspace_id', $workspace->id)->whereNotNull('approval_post_group_id')->select('approval_post_group_id'),
            ))
            ->where(fn ($query) => $query->where('status', PostStatus::PendingApproval->value)->orWhereNotNull('approval_feedback'))
            ->when(! $isApprover, fn ($query) => $query->where('approval_requested_by', $user->id))
            ->with(['socialAccount', 'approvalRequestedBy:id,name'])
            ->orderByDesc('approval_requested_at')
            ->limit(self::LIMIT)
            ->get();

        $channelNames = SocialAccount::query()
            ->where('workspace_id', $workspace->id)
            ->get()
            ->mapWithKeys(fn (SocialAccount $account): array => [$account->id => (string) $account->accountDisplayName()]);

        $items = $ideas->map(fn (Idea $idea): array => $this->ideaItem($idea, $channelNames))
            ->concat($posts->map(fn (Post $post): array => $this->postItem($post)))
            ->sortByDesc('requested_at')
            ->values();

        return Inertia::render('approvals/Index', [
            'isApprover' => $isApprover,
            'hasApprover' => filled($workspace->idea_approver_email),
            'items' => $items,
            'feedbackMax' => self::FEEDBACK_MAX,
        ]);
    }

    public function decideIdea(Request $request, Idea $idea, string $decision): RedirectResponse
    {
        $workspace = $this->approverWorkspace($request);
        abort_unless($idea->workspace_id === $workspace->id, 404);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:'.AiPromptRules::PROMPT_MAX_LENGTH],
            'feedback' => [$decision === 'reject' ? 'required' : 'nullable', 'string', 'max:'.self::FEEDBACK_MAX],
        ]);

        if ($idea->approval_status !== ApprovalStatus::Pending) {
            throw ValidationException::withMessages(['idea' => __('create.ideas.approval.errors.not_pending')]);
        }

        // A card that mirrors posts sent straight from the composer, API or MCP decides those posts.
        if ($idea->approval_post_group_id !== null) {
            $this->decideMirroredPosts($request, $idea, $decision, $validated);

            return back();
        }

        // The boss's edits are kept even if scheduling fails below.
        ApplyApproverReview::execute($idea, $validated['title'] ?? null, $validated['body'] ?? null, $validated['feedback'] ?? null);

        $decision === 'approve' ? ApproveIdea::execute($idea->refresh()) : RejectIdea::execute($idea);

        return back();
    }

    public function decidePost(Request $request, Post $post, string $decision): RedirectResponse
    {
        $workspace = $this->approverWorkspace($request);
        abort_unless($post->workspace_id === $workspace->id, 404);

        $validated = $request->validate([
            'content' => ['nullable', 'string', 'max:'.AiPromptRules::PROMPT_MAX_LENGTH],
            'feedback' => [$decision === 'reject' ? 'required' : 'nullable', 'string', 'max:'.self::FEEDBACK_MAX],
        ]);

        if ($post->status !== PostStatus::PendingApproval) {
            throw ValidationException::withMessages(['post' => __('posts.approvals.errors.not_pending')]);
        }

        $changes = array_filter([
            'content' => filled($validated['content'] ?? null) && trim($validated['content']) !== trim((string) $post->content) ? $validated['content'] : null,
            'approval_feedback' => filled(trim((string) ($validated['feedback'] ?? ''))) ? trim($validated['feedback']) : null,
        ], fn ($value): bool => $value !== null);

        $post->update($changes);

        if ($decision === 'approve') {
            // What the author asked for is kept: their queue slot or time, or going out now when they asked for that.
            $timed = $post->schedule_mode === ScheduleMode::Queue || $post->scheduled_at?->isFuture() === true;
            ApprovePost::execute($post->refresh(), $request->user(), $timed ? [] : ['publish_now' => true]);
        } else {
            RejectPost::execute($post, $request->user());
        }

        return back();
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function decideMirroredPosts(Request $request, Idea $idea, string $decision, array $validated): void
    {
        ApplyApproverReview::execute($idea, $validated['title'] ?? null, $validated['body'] ?? null, $validated['feedback'] ?? null);
        $idea->refresh();

        $posts = Post::query()
            ->where('post_group_id', $idea->approval_post_group_id)
            ->where('status', PostStatus::PendingApproval->value)
            ->get();

        foreach ($posts as $post) {
            $post->update(array_filter([
                'content' => $idea->approval_edited ? (string) $idea->body : null,
                'approval_feedback' => $idea->approval_feedback,
            ], fn ($value): bool => $value !== null));

            if ($decision === 'approve') {
                $timed = $post->schedule_mode === ScheduleMode::Queue || $post->scheduled_at?->isFuture() === true;
                ApprovePost::execute($post->refresh(), $request->user(), $timed ? [] : ['publish_now' => true]);
            } else {
                RejectPost::execute($post, $request->user());
            }
        }
    }

    private function approverWorkspace(Request $request): Workspace
    {
        $workspace = $request->user()->currentWorkspace;
        abort_unless($workspace->isApprover($request->user()), 403);

        return $workspace;
    }

    /**
     * @param  Collection<string, string>  $channelNames
     * @return array<string, mixed>
     */
    private function ideaItem(Idea $idea, Collection $channelNames): array
    {
        return [
            'key' => "idea-{$idea->id}",
            'kind' => 'idea',
            'id' => $idea->id,
            'title' => $idea->title,
            'body' => (string) $idea->body,
            'channels' => collect($idea->approval_channel_ids ?? [])->map(fn (string $id): ?string => $channelNames[$id] ?? null)->filter()->values(),
            'requester' => $idea->approvalRequester?->name,
            'requested_at' => $idea->approval_requested_at?->toIso8601String(),
            'status' => $idea->approval_status?->value,
            'feedback' => $idea->approval_feedback,
            'edited' => (bool) $idea->approval_edited,
            'images' => $idea->mediaItems
                ->concat($idea->approvalPosts->first()?->mediaItems ?? [])
                ->filter(fn (MediaItem $item): bool => $item->isImage())
                ->map(fn (MediaItem $item): string => (string) $item->url)
                ->values(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function postItem(Post $post): array
    {
        $status = match ($post->status) {
            PostStatus::PendingApproval => 'pending',
            PostStatus::Draft => 'rejected',
            default => 'approved',
        };

        return [
            'key' => "post-{$post->id}",
            'kind' => 'post',
            'id' => $post->id,
            'title' => null,
            'body' => (string) $post->content,
            'channels' => collect([$post->socialAccount?->accountDisplayName() ?? $post->platform_name])->filter()->values(),
            'requester' => $post->approvalRequestedBy?->name,
            'requested_at' => $post->approval_requested_at?->toIso8601String(),
            'status' => $status,
            'feedback' => $post->approval_feedback,
            'edited' => false,
            'scheduled_at' => $post->scheduled_at?->toIso8601String(),
            'images' => $post->mediaItems->filter(fn (MediaItem $item): bool => $item->isImage())->map(fn (MediaItem $item): string => (string) $item->url)->values(),
        ];
    }
}
