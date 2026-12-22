<?php

declare(strict_types=1);

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Enums\PostPlatform\ContentType;
use App\Enums\SocialAccount\Platform;
use App\Mail\ContentPlanReviewSubmitted;
use App\Models\BrandProfile;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\Idea;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Mail::fake();
    Storage::fake(config('filesystems.default'));

    $this->planner = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'user_id' => $this->planner->id,
        'account_id' => $this->planner->account_id,
    ]);
    $this->workspace->members()->attach($this->planner->id, membershipPivot('admin'));
    $this->boss = User::factory()->create(['account_id' => $this->planner->account_id, 'email' => 'boss@example.com']);
    $this->workspace->members()->attach($this->boss->id, membershipPivot('admin'));
    $this->workspace->update(['idea_approver_email' => 'Boss@example.com']);
    $this->planner->update(['current_workspace_id' => $this->workspace->id]);
    $this->boss->update(['current_workspace_id' => $this->workspace->id]);
});

/** A brand on its own Page, with finished posts sent to the approver in a first round. */
function sentPlan(string $brandName, int $posts, ?string $approver = null): ContentPlanReview
{
    $test = test();
    $account = SocialAccount::factory()->create([
        'workspace_id' => $test->workspace->id,
        'platform' => Platform::Facebook,
        'display_name' => $brandName,
    ]);
    $brand = BrandProfile::query()->create([
        'workspace_id' => $test->workspace->id,
        'social_account_id' => $account->id,
        'name' => $brandName,
        'approver_email' => $approver,
    ]);
    $plan = $brand->contentPlans()->create([
        'workspace_id' => $test->workspace->id,
        'month' => now()->addMonthNoOverflow()->startOfMonth()->toDateString(),
    ]);

    foreach (range(1, $posts) as $number) {
        $item = $plan->items()->create([
            'code' => "P0{$number}", 'position' => $number, 'status' => ItemStatus::Planned,
            'publish_at' => now()->addMonthNoOverflow()->startOfMonth()->addDays($number),
            'hook' => "{$brandName} hook {$number}", 'caption' => "{$brandName} caption {$number}",
        ]);
        $path = "medias/{$item->id}.png";
        Storage::put($path, 'png');
        $item->images()->create([
            'content_plan_id' => $plan->id, 'position' => 0, 'disk' => config('filesystems.default'),
            'path' => $path, 'original_name' => 'a.png', 'mime_type' => 'image/png', 'size' => 3,
        ]);
    }

    $test->actingAs($test->planner)->post(route('app.content-plans.review', $plan))->assertSessionHasNoErrors();

    return $plan->reviews()->sole();
}

function planPost(ContentPlanReview $review, int $number = 1): ContentPlanItem
{
    return ContentPlanItem::query()->where('content_plan_id', $review->content_plan_id)->where('code', "P0{$number}")->sole();
}

function waitingPost(array $attributes = []): Post
{
    $account = SocialAccount::factory()->create(['workspace_id' => test()->workspace->id, 'platform' => Platform::Facebook]);

    return Post::factory()->create([
        'workspace_id' => test()->workspace->id,
        'user_id' => test()->planner->id,
        'social_account_id' => $account->id,
        'platform' => Platform::Facebook,
        'content_type' => ContentType::FacebookPost,
        'schedule_mode' => ScheduleMode::Custom,
        'content' => 'Waiting post',
        'status' => PostStatus::PendingApproval,
        'scheduled_at' => now()->addWeek(),
        'approval_requested_at' => now(),
        'approval_requested_by' => test()->planner->id,
        ...$attributes,
    ]);
}

test('the inbox gathers the plan posts of every brand with ideas and posts, and the menu counts the same', function () {
    sentPlan('Alpha', 2);
    sentPlan('Beta', 1);
    waitingPost();
    Idea::factory()->create([
        'workspace_id' => $this->workspace->id,
        'approval_status' => ApprovalStatus::Pending,
        'approval_requested_at' => now(),
        'approval_requested_by' => $this->planner->id,
    ]);

    $this->actingAs($this->boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page
            ->where('isApprover', true)
            ->where('pendingApprovals', 5)
            ->has('items', 5)
            ->where('items', fn ($items): bool => collect($items)->every(fn ($item): bool => data_get($item, 'can_decide') === true)
                && collect($items)->countBy('kind')->sortKeys()->all() === ['idea' => 1, 'plan' => 3, 'post' => 1]
                && collect($items)->where('kind', 'plan')->pluck('channels.0.name')->countBy()->all() === ['Alpha' => 2, 'Beta' => 1]));
});

test('someone who approves nothing gets no number in the menu and cannot decide on what they sent', function () {
    $review = sentPlan('Alpha', 1);

    $this->actingAs($this->planner)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page
            ->where('isApprover', false)
            ->where('pendingApprovals', null)
            ->where('items.0.can_decide', false));

    $item = planPost($review);
    $this->post(route('app.approvals.plan-posts.decide', [$item, 'approve']))->assertSessionHasErrors('plan');
    $this->post(route('app.approvals.approve-selected'), ['items' => [['kind' => 'plan', 'id' => $item->id]]])
        ->assertSessionHasErrors("plan-{$item->id}");

    expect($item->fresh()->status)->toBe(ItemStatus::PendingReview);
});

test('a brand with its own approver waits only for that person', function () {
    $editor = User::factory()->create(['account_id' => $this->planner->account_id, 'email' => 'editor@example.com', 'current_workspace_id' => $this->workspace->id]);
    $this->workspace->members()->attach($editor->id, membershipPivot('admin'));
    $review = sentPlan('Alpha', 1, 'Editor@example.com');
    $post = waitingPost();

    $this->actingAs($this->boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->where('pendingApprovals', 1)->where('items.0.kind', 'post')->has('items', 1));

    $this->actingAs($editor)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->where('pendingApprovals', 1)->where('items.0.kind', 'plan')->has('items', 1));
    $this->post(route('app.approvals.approve-selected'), ['items' => [
        ['kind' => 'plan', 'id' => planPost($review)->id],
        ['kind' => 'post', 'id' => $post->id],
    ]])->assertSessionHasErrors("post-{$post->id}");

    expect(planPost($review)->boss_approved)->toBeTrue()
        ->and($post->fresh()->status)->toBe(PostStatus::PendingApproval);
});

test('a plan post answered in the inbox is answered on the emailed page too, and the rest keep waiting', function () {
    $review = sentPlan('Alpha', 2);

    $this->actingAs($this->boss)
        ->post(route('app.approvals.plan-posts.decide', [planPost($review), 'approve']))
        ->assertSessionHasNoErrors();

    expect(planPost($review)->boss_approved)->toBeTrue()
        ->and(planPost($review)->post_id)->not->toBeNull()
        ->and(planPost($review)->post->status)->not->toBe(PostStatus::PendingApproval)
        ->and(planPost($review, 2)->status)->toBe(ItemStatus::PendingReview)
        ->and($review->fresh()->state())->toBe('waiting');
    Mail::assertNotQueued(ContentPlanReviewSubmitted::class);

    $second = planPost($review, 2);
    $this->post(route('app.approvals.plan-posts.decide', [$second, 'reject']))->assertSessionHasErrors('feedback');
    $this->post(route('app.approvals.plan-posts.decide', [$second, 'reject']), ['feedback' => 'New photo'])->assertSessionHasNoErrors();

    expect($second->fresh()->status)->toBe(ItemStatus::NeedsChanges)
        ->and($second->fresh()->boss_feedback)->toBe('New photo')
        ->and($review->fresh()->state())->toBe('answered');
    Mail::assertQueued(ContentPlanReviewSubmitted::class, 1);
});

test('the inbox still takes the answer after the emailed link expired', function () {
    $review = sentPlan('Alpha', 1);
    $this->travelTo($review->expires_at->addDay());

    $this->actingAs($this->boss)
        ->post(route('app.approvals.plan-posts.decide', [planPost($review), 'approve']))
        ->assertSessionHasNoErrors();

    expect(planPost($review)->boss_approved)->toBeTrue();
});

test('approving several keeps the edits and leaves only what fails waiting, with its reason', function () {
    $review = sentPlan('Alpha', 2);
    $post = waitingPost();
    $gone = waitingPost(['status' => PostStatus::Draft]);

    $this->actingAs($this->boss)->post(route('app.approvals.approve-selected'), ['items' => [
        ['kind' => 'post', 'id' => $gone->id],
        ['kind' => 'plan', 'id' => planPost($review)->id],
        ['kind' => 'plan', 'id' => planPost($review, 2)->id],
        ['kind' => 'post', 'id' => $post->id, 'body' => 'Edited by the boss'],
    ]])->assertSessionHasErrors("post-{$gone->id}")->assertSessionDoesntHaveErrors("post-{$post->id}");

    expect($post->fresh()->status)->toBe(PostStatus::Scheduled)
        ->and($post->fresh()->content)->toContain('Edited by the boss')
        ->and($review->fresh()->state())->toBe('answered')
        ->and($gone->fresh()->status)->toBe(PostStatus::Draft);
});

test('nothing of another workspace can be approved from here', function () {
    $foreign = Post::factory()->create(['status' => PostStatus::PendingApproval, 'approval_requested_at' => now()]);

    $this->actingAs($this->boss)
        ->post(route('app.approvals.approve-selected'), ['items' => [['kind' => 'post', 'id' => $foreign->id]]])
        ->assertSessionHasErrors("post-{$foreign->id}");

    expect($foreign->fresh()->status)->toBe(PostStatus::PendingApproval);
});
