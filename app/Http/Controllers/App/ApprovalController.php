<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Approval\ApproveSelected;
use App\Actions\Approval\DecideIdea;
use App\Actions\Approval\DecidePlanPosts;
use App\Actions\Approval\DecidePost;
use App\Actions\Approval\ListPendingApprovals;
use App\Actions\ContentPlan\Module\Publish\PublishToFacebookPage;
use App\Actions\ContentPlan\Module\Review\SubmitContentPlanReview;
use App\Dto\MediaItem;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Approval\ApproveSelectedRequest;
use App\Http\Requests\App\Approval\DecidePlanPostRequest;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\Idea;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\AiPromptRules;
use App\Support\ContentPlan\PlannedTime;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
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

    private const int DECIDED_LIMIT = 50;

    public function index(Request $request): Response
    {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        $isApprover = $workspace->isApprover($user);

        // everything waiting is listed, like the number in the menu; only what was already decided is cut to the latest
        $ideas = $this->withDecided(
            Idea::query()->where('workspace_id', $workspace->id)->whereNotNull('approval_status')->where('approval_status', '!=', ApprovalStatus::Pending),
            ListPendingApprovals::ideas($workspace),
            $isApprover ? null : $user,
            ['approvalRequester:id,name'],
        );

        $posts = $this->withDecided(
            Post::query()->where('workspace_id', $workspace->id)->whereNotNull('approval_requested_at')->whereNotNull('approval_feedback')->where('status', '!=', PostStatus::PendingApproval),
            ListPendingApprovals::posts($workspace),
            $isApprover ? null : $user,
            ['socialAccount', 'approvalRequestedBy:id,name'],
        );

        $channelNames = SocialAccount::query()
            ->where('workspace_id', $workspace->id)
            ->get()
            ->mapWithKeys(fn (SocialAccount $account): array => [$account->id => (string) $account->accountDisplayName()]);

        $items = $ideas->toBase()->map(fn (Idea $idea): array => $this->ideaItem($idea, $channelNames, $isApprover))
            ->concat($posts->toBase()->map(fn (Post $post): array => $this->postItem($post, $isApprover)))
            ->sortByDesc('requested_at')
            ->concat(ListPendingApprovals::planPosts($workspace, $user)->map(fn (array $entry): array => $this->planItem($entry)))
            ->values();

        return Inertia::render('approvals/Index', [
            'isApprover' => ListPendingApprovals::isReviewer($workspace, $user),
            'hasApprover' => filled($workspace->idea_approver_email),
            'items' => $items,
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

        DecideIdea::execute($idea, $decision === 'approve', $validated);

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

        DecidePost::execute($post, $request->user(), $decision === 'approve', $validated);

        return back();
    }

    public function decidePlanPost(DecidePlanPostRequest $request, ContentPlanItem $item, string $decision): RedirectResponse
    {
        DecidePlanPosts::execute($request->user()->currentWorkspace, $request->user(), [
            $item->id => ['approved' => $decision === 'approve', 'feedback' => $request->validated('feedback')],
        ]);

        return back();
    }

    /**
     * Approves everything the approver picked. Each one is decided on its own: what cannot be approved stays waiting
     * and comes back with its reason, and the others go through.
     */
    public function approveSelected(ApproveSelectedRequest $request): RedirectResponse
    {
        $errors = ApproveSelected::execute($request->user()->currentWorkspace, $request->user(), $request->validated('items'));

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return back();
    }

    private function approverWorkspace(Request $request): Workspace
    {
        $workspace = $request->user()->currentWorkspace;
        abort_unless($workspace->isApprover($request->user()), 403);

        return $workspace;
    }

    /**
     * Everything pending plus the latest decided ones; for `$requester` only their own requests.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $decided
     * @param  Builder<TModel>  $pending
     * @param  list<string>  $relations
     * @return EloquentCollection<int, TModel>
     */
    private function withDecided(Builder $decided, Builder $pending, ?User $requester, array $relations): EloquentCollection
    {
        $load = fn (Builder $query): Builder => $query
            ->when($requester !== null, fn (Builder $query): Builder => $query->where('approval_requested_by', $requester->id))
            ->with($relations)
            ->orderByDesc('approval_requested_at');

        return $load($pending)->get()->concat($load($decided)->limit(self::DECIDED_LIMIT)->get());
    }

    /**
     * @param  Collection<string, string>  $channelNames
     * @return array<string, mixed>
     */
    private function ideaItem(Idea $idea, Collection $channelNames, bool $isApprover): array
    {
        return [
            'key' => "idea-{$idea->id}",
            'kind' => 'idea',
            'id' => $idea->id,
            'title' => $idea->title,
            'body' => (string) $idea->body,
            'channels' => collect($idea->approval_channel_ids ?? [])
                ->filter(fn (string $id): bool => $channelNames->has($id))
                ->map(fn (string $id): array => ['id' => $id, 'name' => $channelNames->get($id)])
                ->values(),
            'can_decide' => $isApprover && $idea->approval_status === ApprovalStatus::Pending,
            'feedback_max' => self::FEEDBACK_MAX,
            'requester' => $idea->approvalRequester?->name,
            'requested_at' => $idea->approval_requested_at?->toIso8601String(),
            'status' => $idea->approval_status?->value,
            'feedback' => $idea->approval_feedback,
            'edited' => (bool) $idea->approval_edited,
            'images' => $idea->mediaItems->filter(fn (MediaItem $item): bool => $item->isImage())->map(fn (MediaItem $item): string => (string) $item->url)->values(),
            'planned_publish_at' => $idea->planned_publish_at?->toIso8601String(),
            'planned_time_passed' => $idea->planned_publish_at !== null && ! PlannedTime::isSchedulable($idea->planned_publish_at),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function postItem(Post $post, bool $isApprover): array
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
            'channels' => $this->channel($post->socialAccount, $post->platform_name),
            'can_decide' => $isApprover && $status === 'pending',
            'feedback_max' => self::FEEDBACK_MAX,
            'requester' => $post->approvalRequestedBy?->name,
            'requested_at' => $post->approval_requested_at?->toIso8601String(),
            'status' => $status,
            'feedback' => $post->approval_feedback,
            'edited' => false,
            'scheduled_at' => $post->scheduled_at?->toIso8601String(),
            'images' => $post->mediaItems->filter(fn (MediaItem $item): bool => $item->isImage())->map(fn (MediaItem $item): string => (string) $item->url)->values(),
        ];
    }

    /**
     * A content plan post, with the text and images as they are now: what a yes sends out.
     *
     * @param  array{item: ContentPlanItem, review: ContentPlanReview, can_decide: bool}  $entry
     * @return array<string, mixed>
     */
    private function planItem(array $entry): array
    {
        ['item' => $item, 'review' => $review, 'can_decide' => $canDecide] = $entry;
        $brand = $item->plan->brand;

        return [
            'key' => "plan-{$item->id}",
            'kind' => 'plan',
            'id' => $item->id,
            'title' => "{$item->code} · {$item->hook}",
            'body' => PublishToFacebookPage::message($item),
            'channels' => $this->channel($brand->socialAccount, $brand->name),
            'can_decide' => $canDecide,
            'feedback_max' => SubmitContentPlanReview::FEEDBACK_MAX,
            'requester' => $review->sender?->name,
            'requested_at' => $review->sent_at?->toIso8601String(),
            'status' => 'pending',
            'feedback' => $item->boss_feedback,
            'edited' => false,
            'images' => $item->images->sortBy('position')->map(fn (ContentPlanImage $image): string => $image->url())->values(),
            'planned_publish_at' => $item->publish_at?->toIso8601String(),
            'planned_time_passed' => $item->publish_at?->isPast() === true,
        ];
    }

    /**
     * The one channel of a post; a channel no longer connected is told apart by its name.
     *
     * @return list<array{id: string, name: string}>
     */
    private function channel(?SocialAccount $account, ?string $fallbackName): array
    {
        $name = $account?->accountDisplayName() ?? $fallbackName;

        if (blank($name)) {
            return [];
        }

        return [['id' => $account?->id ?? $name, 'name' => $name]];
    }
}
