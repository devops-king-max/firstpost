<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildChannelScorecards;
use App\Actions\Overview\ListThingsToActOn;
use App\Actions\SocialAccount\BuildPostingGoalProgress;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\PublishStatus;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Status;
use App\Enums\User\WeekStart;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\BrandProfile;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\Idea;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    config(['trypost.self_hosted' => true]);
    // the middle of next month, a fixed hour, so "in 8 days" and "7 days ago" never cross a boundary by chance
    $this->travelTo(CarbonImmutable::now('UTC')->addMonthNoOverflow()->startOfMonth()->addDays(14)->setTime(10, 0));

    $this->owner = User::factory()->create(['timezone' => 'UTC']);
    $this->workspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->owner->account_id,
    ]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
    $this->owner = $this->owner->fresh();
});

function overviewChannel(array $attributes = [], ?Workspace $workspace = null): SocialAccount
{
    return SocialAccount::factory()->facebook()->create([
        'workspace_id' => ($workspace ?? test()->workspace)->id,
        ...$attributes,
    ]);
}

function overviewPost(SocialAccount $channel, array $attributes = []): Post
{
    return Post::factory()->forAccount($channel)->create([
        'workspace_id' => $channel->workspace_id,
        'user_id' => test()->owner->id,
        ...$attributes,
    ]);
}

function overviewPendingPost(User $requester): Post
{
    return overviewPost(overviewChannel(), [
        'status' => PostStatus::PendingApproval,
        'approval_requested_at' => now(),
        'approval_requested_by' => $requester->id,
        'scheduled_at' => now()->addWeek(),
    ]);
}

function overviewPlanItem(SocialAccount $channel, CarbonImmutable $publishAt, ItemStatus $status = ItemStatus::Planned): ContentPlanItem
{
    $brand = BrandProfile::query()->firstOrCreate(
        ['workspace_id' => $channel->workspace_id, 'social_account_id' => $channel->id],
        ['name' => $channel->display_name],
    );
    $plan = $brand->contentPlans()->firstOrCreate(
        ['month' => $publishAt->startOfMonth()->toDateString()],
        ['workspace_id' => $channel->workspace_id],
    );
    $number = $plan->items()->count() + 1;

    return $plan->items()->create([
        'code' => "P0{$number}", 'position' => $number, 'status' => $status,
        'publish_at' => $publishAt, 'hook' => 'Hook', 'caption' => 'Caption',
    ]);
}

/** @return list<array<string, mixed>> */
function overviewActions(User $user): array
{
    return ListThingsToActOn::execute(test()->workspace->fresh(), $user);
}

/** @return array<string, mixed>|null */
function overviewAction(User $user, string $kind): ?array
{
    return collect(overviewActions($user))->firstWhere('kind', $kind);
}

/** @return array<string, mixed> */
function overviewProps(User $user): array
{
    $props = [];

    test()->actingAs($user)->get(route('app.overview'))->assertOk()->assertInertia(
        function (AssertableInertia $page) use (&$props): void {
            $props = $page->component('overview/Index')->toArray()['props'];
        },
    );

    return $props;
}

test('an empty workspace has nothing to act on and no page rows', function () {
    $props = overviewProps($this->owner);

    expect($props['actions'])->toBe([])
        ->and($props['channels'])->toBe([]);
});

test('posts and ideas waiting for the approver show one row with the count the menu and the inbox show', function () {
    $boss = workspaceMember($this->workspace, 'admin', ['email' => 'boss@example.com']);
    $this->workspace->update(['idea_approver_email' => 'boss@example.com']);
    overviewPendingPost($this->owner);
    overviewPendingPost($this->owner);
    Idea::factory()->create([
        'workspace_id' => $this->workspace->id,
        'approval_status' => ApprovalStatus::Pending,
        'approval_requested_at' => now(),
    ]);

    $props = overviewProps($boss);
    $row = collect($props['actions'])->firstWhere('kind', 'approvals');

    expect($row['count'])->toBe(3)
        ->and($row['can_act'])->toBeTrue()
        ->and($props['pendingApprovals'])->toBe(3);

    $this->actingAs($boss)->get(route('app.approvals.index'))->assertInertia(
        fn (AssertableInertia $page) => $page->where('items', fn ($items): bool => collect($items)->where('can_decide', true)->count() === 3),
    );
});

test('a brand approver gets the number the menu shows', function () {
    $approver = workspaceMember($this->workspace, 'member', ['email' => 'brand@example.com']);
    BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => overviewChannel()->id,
        'name' => 'Brand',
        'approver_email' => 'brand@example.com',
    ]);
    overviewPendingPost($this->owner);

    // a brand approver decides on content plan posts only, so this post is not theirs to count
    expect(overviewProps($approver)['pendingApprovals'])->toBe(0)
        ->and(overviewAction($approver, 'approvals'))->toBeNull();
});

test('a member who only sees their own requests counts those, like the inbox', function () {
    $member = workspaceMember($this->workspace, 'approval');
    overviewPendingPost($member);
    overviewPendingPost($this->owner);
    Idea::factory()->create([
        'workspace_id' => $this->workspace->id,
        'approval_status' => ApprovalStatus::Pending,
        'approval_requested_at' => now(),
        'approval_requested_by' => $member->id,
    ]);

    $row = overviewAction($member, 'approvals');

    expect($row['count'])->toBe(2)->and($row['can_act'])->toBeFalse();

    $this->actingAs($member)->get(route('app.approvals.index'))->assertInertia(
        fn (AssertableInertia $page) => $page->where('items', fn ($items): bool => collect($items)->where('status', 'pending')->count() === 2),
    );
});

test('nothing waiting means no approval row', function () {
    expect(overviewAction($this->owner, 'approvals'))->toBeNull();
});

test('a disconnected channel is named and an admin may reconnect it', function () {
    $channel = overviewChannel(['display_name' => 'Mộc Coffee']);
    $channel->update(['status' => Status::TokenExpired]);
    overviewChannel();

    $row = overviewAction($this->owner, 'disconnected');

    expect($row['count'])->toBe(1)
        ->and($row['can_act'])->toBeTrue()
        ->and($row['channel'])->toBe(['id' => $channel->id, 'platform' => 'facebook', 'name' => 'Mộc Coffee']);

    expect(overviewAction(workspaceMember($this->workspace), 'disconnected')['can_act'])->toBeFalse();
});

test('several disconnected channels share one row without a single channel', function () {
    overviewChannel(['status' => Status::Disconnected]);
    overviewChannel(['status' => Status::TokenExpired]);

    $row = overviewAction($this->owner, 'disconnected');

    expect($row['count'])->toBe(2)->and($row['channel'])->toBeNull();
});

test('only posts that failed in the last 7 days and are still failed are counted', function () {
    $channel = overviewChannel();
    $recent = overviewPost($channel, ['status' => PostStatus::Failed, 'publication_updated_at' => now()->subDay()]);
    overviewPost($channel, ['status' => PostStatus::Failed, 'publication_updated_at' => now()->subDays(8)]);
    overviewPost($channel, ['status' => PostStatus::Published, 'publication_updated_at' => now()->subDay()]);
    $foreign = Workspace::factory()->create(['user_id' => $this->owner->id, 'account_id' => $this->owner->account_id]);
    overviewPost(overviewChannel(workspace: $foreign), ['status' => PostStatus::Failed, 'publication_updated_at' => now()]);

    $row = overviewAction($this->owner, 'failed');

    expect($row['count'])->toBe(1)->and($row['post_id'])->toBe($recent->id);
});

test('two failed posts point at the list, not at one of them', function () {
    $channel = overviewChannel();
    overviewPost($channel, ['status' => PostStatus::Failed, 'publication_updated_at' => now()]);
    overviewPost($channel, ['status' => PostStatus::Failed, 'publication_updated_at' => now()]);

    $row = overviewAction($this->owner, 'failed');

    expect($row['count'])->toBe(2)->and($row['post_id'])->toBeNull();
});

test('posts due within 7 days without an image are counted and later ones are not', function () {
    $channel = overviewChannel();
    overviewPlanItem($channel, CarbonImmutable::now()->addDays(3));
    overviewPlanItem($channel, CarbonImmutable::now()->addDays(8));

    expect(overviewAction($this->owner, 'missing_images')['count'])->toBe(1);
});

test('no post waiting for an image means no image row', function () {
    overviewPlanItem(overviewChannel(), CarbonImmutable::now()->addDays(8));

    expect(overviewAction($this->owner, 'missing_images'))->toBeNull();
});

test('scheduled until is the last scheduled or planned day in the viewer zone', function () {
    $this->owner->update(['timezone' => 'Asia/Ho_Chi_Minh']);
    $scheduled = overviewChannel(['display_name' => 'A']);
    $planned = overviewChannel(['display_name' => 'B']);
    $empty = overviewChannel(['display_name' => 'C']);
    $base = CarbonImmutable::now('UTC')->addDays(3)->setTime(20, 0);
    overviewPost($scheduled, ['status' => PostStatus::Scheduled, 'scheduled_at' => $base]);
    overviewPost($scheduled, ['status' => PostStatus::Scheduled, 'scheduled_at' => $base->subDay()]);
    overviewPost($planned, ['status' => PostStatus::Scheduled, 'scheduled_at' => $base]);
    overviewPlanItem($planned, $base->addDays(4));
    overviewPlanItem($planned, $base->addDays(9), ItemStatus::AiDraft);
    overviewPost($empty, ['status' => PostStatus::Draft, 'scheduled_at' => $base]);
    overviewPost($empty, ['status' => PostStatus::Published, 'scheduled_at' => $base]);

    $rows = collect(overviewProps($this->owner->fresh())['channels'])->keyBy('id');

    // 20:00 UTC is already the next day in Vietnam
    expect($rows[$scheduled->id]['scheduled_until'])->toBe($base->addDay()->toDateString())
        ->and($rows[$scheduled->id]['next_post_at'])->toBe($base->subDay()->toIso8601String())
        ->and($rows[$planned->id]['scheduled_until'])->toBe($base->addDays(5)->toDateString())
        ->and($rows[$empty->id]['scheduled_until'])->toBeNull()
        ->and($rows[$empty->id]['next_post_at'])->toBeNull();
});

test('the weekly progress equals the posting goal progress for the viewer', function () {
    $this->owner->update(['week_starts_on' => WeekStart::Sunday]);
    $channel = overviewChannel(['posting_goal' => 5]);
    overviewPost($channel, [
        'status' => PostStatus::Published,
        'publish_status' => PublishStatus::Published,
        'published_at' => now()->subHour(),
    ]);
    $noGoal = overviewChannel(['posting_goal' => null]);

    $expected = BuildPostingGoalProgress::forChannels(SocialAccount::query()->get(), WeekStart::Sunday);
    $rows = collect(overviewProps($this->owner->fresh())['channels'])->keyBy('id');

    expect($rows[$channel->id]['sent_this_week'])->toBe($expected[$channel->id]['sent_this_week'])->toBe(1)
        ->and($rows[$channel->id]['posting_goal'])->toBe(5)
        ->and($rows[$noGoal->id]['posting_goal'])->toBeNull();
});

test('another workspace channel never appears', function () {
    $mine = overviewChannel();
    $foreign = Workspace::factory()->create(['user_id' => $this->owner->id, 'account_id' => $this->owner->account_id]);
    overviewChannel(['status' => Status::Disconnected], $foreign);

    $props = overviewProps($this->owner);

    expect(array_column($props['channels'], 'id'))->toBe([$mine->id])
        ->and($props['actions'])->toBe([]);
});

test('engagement is deferred and equals the scorecard change', function () {
    $channel = overviewChannel();
    $instagram = SocialAccount::factory()->instagram()->create(['workspace_id' => $this->workspace->id]);
    $yesterday = CarbonImmutable::now('UTC')->subDay();

    foreach ([[$yesterday, 120], [$yesterday->subDays(28), 100]] as [$day, $engagements]) {
        AnalyticsPageDailyInsight::query()->create([
            'workspace_id' => $this->workspace->id,
            'social_account_id' => $channel->id,
            'date' => $day->toDateString(),
            'metrics' => ['views' => 1000, 'engagements' => $engagements],
            'collected_at' => now(),
        ]);
    }

    $card = app(BuildChannelScorecards::class)->execute($this->workspace, collect([$channel]), 28, 'UTC')[0];

    $this->actingAs($this->owner)->get(route('app.overview'))->assertInertia(
        fn (AssertableInertia $page) => $page
            ->missing('engagement')
            ->loadDeferredProps(fn (AssertableInertia $reload) => $reload
                // a whole number loses its decimals on the way through JSON
                ->where("engagement.{$channel->id}", fn (int|float $change): bool => (float) $change === $card['changes']['engagements'])
                ->where("engagement.{$instagram->id}", null)),
    );

    expect($card['changes']['engagements'])->toBe(20.0);
});

test('app home sends an approver to the overview and anyone else to the calendar', function () {
    $boss = workspaceMember($this->workspace, 'admin', ['email' => 'boss@example.com']);
    $brandApprover = workspaceMember($this->workspace, 'member', ['email' => 'brand@example.com']);
    $member = workspaceMember($this->workspace);
    $this->workspace->update(['idea_approver_email' => 'boss@example.com']);
    BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => overviewChannel()->id,
        'name' => 'Brand',
        'approver_email' => 'brand@example.com',
    ]);

    $this->actingAs($boss)->get(route('app.home'))->assertRedirect(route('app.overview'));
    $this->actingAs($brandApprover)->get(route('app.home'))->assertRedirect(route('app.overview'));
    $this->actingAs($member)->get(route('app.home'))->assertRedirect(route('app.calendar'));
});

test('app home without a workspace still goes to the calendar', function () {
    $user = User::factory()->create(['current_workspace_id' => null]);

    $this->actingAs($user)->get(route('app.home'))->assertRedirect(route('app.calendar'));
});

/** A review round of the item's month that still waits for an answer on it. */
function overviewReviewRound(ContentPlanItem $item, string $approverEmail, User $sender): ContentPlanReview
{
    $item->update(['status' => ItemStatus::PendingReview]);

    return ContentPlanReview::query()->create([
        'content_plan_id' => $item->content_plan_id, 'round' => 1,
        'approver_email' => $approverEmail, 'sent_by' => $sender->id,
        'sent_at' => now(), 'expires_at' => now()->addWeek(),
        'items' => [['id' => $item->id]], 'results' => [],
    ]);
}

test('a brand approver counts the plan posts of an open review round', function () {
    $approver = workspaceMember($this->workspace, 'member', ['email' => 'brand@example.com']);
    $item = overviewPlanItem(overviewChannel(), CarbonImmutable::now()->addDays(20));
    $item->plan->brand->update(['approver_email' => 'brand@example.com']);
    overviewReviewRound($item, 'brand@example.com', $this->owner);

    $row = overviewAction($approver, 'approvals');

    expect($row['count'])->toBe(1)->and($row['can_act'])->toBeTrue();
});

test('the workspace approver count includes content plan posts sent to them', function () {
    $boss = workspaceMember($this->workspace, 'admin', ['email' => 'boss@example.com']);
    $this->workspace->update(['idea_approver_email' => 'boss@example.com']);
    overviewPendingPost($this->owner);
    $item = overviewPlanItem(overviewChannel(), CarbonImmutable::now()->addDays(20));
    overviewReviewRound($item, 'boss@example.com', $this->owner);

    expect(overviewAction($boss, 'approvals')['count'])->toBe(2);
});

test('a member counts the plan posts of the round they sent', function () {
    $member = workspaceMember($this->workspace, 'member');
    $item = overviewPlanItem(overviewChannel(), CarbonImmutable::now()->addDays(20));
    overviewReviewRound($item, 'brand@example.com', $member);

    $row = overviewAction($member, 'approvals');

    expect($row['count'])->toBe(1)->and($row['can_act'])->toBeFalse();
});

test('published, failed and off calendar plan posts do not extend scheduled until', function (ItemStatus $status, bool $offCalendar) {
    $channel = overviewChannel();
    overviewPlanItem($channel, CarbonImmutable::now()->addDays(3), $status)
        ->update(['keep_off_calendar' => $offCalendar]);

    expect(overviewProps($this->owner)['channels'][0]['scheduled_until'])->toBeNull();
})->with([
    'published' => [ItemStatus::Published, false],
    'failed' => [ItemStatus::Failed, false],
    'kept off the calendar' => [ItemStatus::Planned, true],
]);

test('a scheduled post whose time has passed is not the next post', function () {
    $channel = overviewChannel();
    overviewPost($channel, ['status' => PostStatus::Scheduled, 'scheduled_at' => now()->subHour()]);

    expect(overviewProps($this->owner)['channels'][0]['next_post_at'])->toBeNull();
});

test('the image row points at the brand and month of the nearest post without an image', function () {
    $later = overviewChannel(['display_name' => 'Aaa']);
    $sooner = overviewChannel(['display_name' => 'Zzz']);
    // five days before the month turns, so the nearest post is in next month's plan
    $this->travelTo(CarbonImmutable::now('UTC')->endOfMonth()->subDays(2)->setTime(10, 0));
    $nearest = overviewPlanItem($sooner, CarbonImmutable::now()->addDays(4));
    overviewPlanItem($later, CarbonImmutable::now()->addDays(6));

    expect(overviewAction($this->owner, 'missing_images')['plan'])->toBe([
        'brand' => $nearest->plan->brand_profile_id,
        'month' => CarbonImmutable::now()->addDays(4)->format('Y-m'),
    ]);
});

test('only someone who may connect channels is offered to', function () {
    expect(overviewProps($this->owner)['canConnectChannels'])->toBeTrue()
        ->and(overviewProps(workspaceMember($this->workspace))['canConnectChannels'])->toBeFalse();
});
