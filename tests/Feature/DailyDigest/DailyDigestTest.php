<?php

declare(strict_types=1);

use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Post\PublishStatus;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Status;
use App\Jobs\SendDailyDigest;
use App\Mail\DailyDigest;
use App\Models\BrandProfile;
use App\Models\ContentPlanItem;
use App\Models\NotificationPreference;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

const DIGEST_ZONE = 'Asia/Ho_Chi_Minh';

beforeEach(function () {
    // the middle of next month at 07:00 in the recipient's zone, so no window crosses a month by chance
    $this->sendAt = CarbonImmutable::now(DIGEST_ZONE)->addMonthNoOverflow()->startOfMonth()->addDays(14)->setTime(7, 0);
    $this->travelTo($this->sendAt);
    Mail::fake();
    config(['trypost.self_hosted' => true]);

    $this->owner = User::factory()->create(['timezone' => 'UTC']);
    $this->workspace = digestWorkspace($this->owner);
    $this->boss = digestApprover($this->workspace, 'boss@example.com');
});

function digestWorkspace(User $owner): Workspace
{
    $workspace = Workspace::factory()->create([
        'user_id' => $owner->id,
        'account_id' => $owner->account_id,
        'idea_approver_email' => 'boss@example.com',
    ]);
    $workspace->members()->attach($owner->id, membershipPivot('admin'));

    return $workspace;
}

function digestApprover(Workspace $workspace, string $email, string $timezone = DIGEST_ZONE): User
{
    return workspaceMember($workspace, 'admin', ['email' => $email, 'timezone' => $timezone]);
}

function digestPost(SocialAccount $channel, array $attributes = []): Post
{
    return Post::factory()->forAccount($channel)->create([
        'workspace_id' => $channel->workspace_id,
        'user_id' => test()->owner->id,
        ...$attributes,
    ]);
}

function digestScheduledPost(SocialAccount $channel, CarbonImmutable $at): Post
{
    return digestPost($channel, ['status' => PostStatus::Scheduled, 'scheduled_at' => $at->utc()]);
}

function digestPendingPost(SocialAccount $channel): Post
{
    return digestPost($channel, ['status' => PostStatus::PendingApproval, 'approval_requested_at' => now()]);
}

function digestChannel(array $attributes = [], ?Workspace $workspace = null): SocialAccount
{
    return SocialAccount::factory()->facebook()->create([
        'workspace_id' => ($workspace ?? test()->workspace)->id,
        ...$attributes,
    ]);
}

function sendDigests(): void
{
    test()->artisan('digest:send-daily')->assertSuccessful();
}

/** @return Collection<int, DailyDigest> */
function sentDigests(): Collection
{
    return Mail::queued(DailyDigest::class);
}

test('a recipient with something pending gets one email with the right counts', function () {
    $channel = digestChannel(['display_name' => 'Tea Page']);
    digestPendingPost($channel);
    digestPendingPost($channel);
    digestPost($channel, ['status' => PostStatus::Failed, 'publication_updated_at' => now()->subDay()]);
    digestChannel(['display_name' => 'Cold Page', 'status' => Status::Disconnected]);

    sendDigests();

    expect(sentDigests())->toHaveCount(1);
    $digest = sentDigests()->first();
    expect($digest->hasTo('boss@example.com'))->toBeTrue()
        ->and($digest->approvals['count'])->toBe(2)
        ->and($digest->failedCount)->toBe(1)
        ->and($digest->disconnected['names'])->toBe(['Cold Page'])
        ->and($digest->today)->toBe([]);
});

test('nothing to act on and nothing going out today sends nothing', function () {
    $channel = digestChannel();
    digestScheduledPost($channel, $this->sendAt->addDays(10));

    sendDigests();

    Mail::assertNothingQueued();
});

test('a post going out today is listed per channel, in the recipient zone', function () {
    $channel = digestChannel(['display_name' => 'Tea Page']);
    $other = digestChannel(['display_name' => 'Coffee Page']);
    digestScheduledPost($channel, $this->sendAt->setTime(23, 30));
    digestScheduledPost($channel, $this->sendAt->setTime(9, 15));
    digestScheduledPost($other, $this->sendAt->addDay()->setTime(0, 30));

    sendDigests();

    $today = sentDigests()->first()->today;
    expect($today)->toHaveCount(1)
        ->and($today[0]['name'])->toBe('Tea Page')
        ->and(array_map(fn ($at) => $at->setTimezone(DIGEST_ZONE)->format('H:i'), $today[0]['times']))->toBe(['09:15', '23:30']);
});

test('a page whose schedule ends within three days is listed as running out', function () {
    $soon = digestChannel(['display_name' => 'Soon Page']);
    $later = digestChannel(['display_name' => 'Later Page']);
    digestChannel(['display_name' => 'Idle Page']);
    digestScheduledPost($soon, $this->sendAt->addDays(3)->setTime(20, 0));
    digestScheduledPost($later, $this->sendAt->addDays(4)->setTime(1, 0));

    sendDigests();

    expect(array_column(sentDigests()->first()->runningOut, 'name'))->toBe(['Soon Page']);
});

test('it sends at the recipient local 07:00 and not at another hour', function () {
    digestPendingPost(digestChannel());

    $this->travelTo($this->sendAt->subHour());
    sendDigests();
    $this->travelTo($this->sendAt->addHour());
    sendDigests();
    Mail::assertNothingQueued();

    $this->travelTo($this->sendAt);
    sendDigests();
    Mail::assertQueuedCount(1);
});

test('a second run in the same local day sends nothing, the next day sends again', function () {
    digestPendingPost(digestChannel());

    sendDigests();
    sendDigests();
    Mail::assertQueuedCount(1);

    $this->travelTo($this->sendAt->addDay());
    sendDigests();
    Mail::assertQueuedCount(2);
});

test('a user in another zone gets theirs at their own 07:00', function () {
    BrandProfile::create(['workspace_id' => $this->workspace->id, 'name' => 'Brand', 'approver_email' => 'far@example.com']);
    digestApprover($this->workspace, 'far@example.com', 'America/New_York');
    $channel = digestChannel();
    digestPendingPost($channel);
    // a brand approver decides on plan posts only, so give them a post going out today
    digestScheduledPost($channel, CarbonImmutable::now('America/New_York')->setTime(12, 0)->addDay());

    sendDigests();
    expect(sentDigests()->filter->hasTo('far@example.com'))->toHaveCount(0);

    $this->travelTo(CarbonImmutable::now('America/New_York')->addDay()->setTime(7, 0));
    sendDigests();
    expect(sentDigests()->filter->hasTo('far@example.com'))->toHaveCount(1);
});

test('a user who switched the digest off gets none', function () {
    NotificationPreference::factory()->create(['user_id' => $this->boss->id, 'daily_digest' => false]);
    digestPendingPost(digestChannel());

    sendDigests();

    Mail::assertNothingQueued();
});

test('a member who approves nothing gets none', function () {
    workspaceMember($this->workspace, 'admin', ['email' => 'writer@example.com', 'timezone' => DIGEST_ZONE]);
    digestPendingPost(digestChannel());

    sendDigests();

    expect(sentDigests())->toHaveCount(1)
        ->and(sentDigests()->first()->hasTo('writer@example.com'))->toBeFalse();
});

test('an approver of two workspaces gets one email for each', function () {
    $second = digestWorkspace($this->owner);
    $second->members()->attach($this->boss->id, membershipPivot('admin'));
    digestPendingPost(digestChannel());
    digestPendingPost(digestChannel([], $second));

    sendDigests();

    expect(sentDigests()->map->workspace->pluck('id')->sort()->values()->all())
        ->toBe(collect([$this->workspace->id, $second->id])->sort()->values()->all());
});

test('the notification switch saves on its own and is on by default', function () {
    $this->actingAs($this->boss)->get(route('app.notifications.preferences'))
        ->assertInertia(fn ($page) => $page->where('preferences.daily_digest', true));

    $this->actingAs($this->boss)
        ->patchJson(route('app.notifications.preferences.update'), ['daily_digest' => false])
        ->assertNoContent();

    expect(NotificationPreference::query()->where('user_id', $this->boss->id)->sole()->daily_digest)->toBeFalse();
});

function digestPublishedPost(SocialAccount $channel, CarbonImmutable $at): Post
{
    return digestPost($channel, ['status' => PostStatus::Published, 'publish_status' => PublishStatus::Published, 'published_at' => $at->utc()]);
}

function digestSentOn(Workspace $workspace, User $user): mixed
{
    return DB::table('user_workspace')->where('workspace_id', $workspace->id)->where('user_id', $user->id)->value('daily_digest_sent_on');
}

test('a channel with nothing scheduled is listed only while its last post is at most 7 days old', function () {
    $emptied = digestChannel(['display_name' => 'Emptied Page']);
    $silent = digestChannel(['display_name' => 'Silent Page']);
    digestChannel(['display_name' => 'Never Page']);
    digestPublishedPost($emptied, $this->sendAt->subDays(6));
    digestPublishedPost($silent, $this->sendAt->subDays(8));

    sendDigests();

    $runningOut = sentDigests()->first()->runningOut;
    expect(array_column($runningOut, 'name'))->toBe(['Emptied Page'])
        ->and($runningOut[0]['date'])->toBeNull();
});

test('an overdue post and a disconnected channel are not going out today', function () {
    $connected = digestChannel(['display_name' => 'Tea Page']);
    $lost = digestChannel(['display_name' => 'Cold Page', 'status' => Status::Disconnected]);
    digestScheduledPost($connected, $this->sendAt->subHour());
    digestScheduledPost($lost, $this->sendAt->addHours(2));

    sendDigests();

    expect(sentDigests()->first()->today)->toBe([]);
});

test('a content plan post without a real post of its own is going out today', function () {
    $channel = digestChannel(['display_name' => 'Tea Page']);
    $brand = BrandProfile::create(['workspace_id' => $this->workspace->id, 'social_account_id' => $channel->id, 'name' => 'Brand']);
    $plan = $brand->contentPlans()->create(['workspace_id' => $this->workspace->id, 'month' => $this->sendAt->startOfMonth()]);
    ContentPlanItem::create([
        'content_plan_id' => $plan->id,
        'position' => 1,
        'code' => 'P1',
        'status' => ItemStatus::Scheduled,
        'publish_at' => $this->sendAt->addHours(3)->utc(),
    ]);

    sendDigests();

    expect(sentDigests()->first()->today)->toHaveCount(1);
});

test('an account without app access gets no digest, from the command or a queued job', function () {
    digestPendingPost(digestChannel());
    config(['trypost.self_hosted' => false]);

    sendDigests();
    (new SendDailyDigest($this->boss, $this->workspace))->handle();

    Mail::assertNothingQueued();
});

test('the command queues nothing for an account without app access', function () {
    Queue::fake();
    config(['trypost.self_hosted' => false]);

    sendDigests();

    Queue::assertNotPushed(SendDailyDigest::class);
});

test('a send that throws does not mark the day as sent', function () {
    digestPendingPost(digestChannel());
    Mail::shouldReceive('to')->andThrow(new RuntimeException('queue down'));

    expect(fn () => (new SendDailyDigest($this->boss, $this->workspace))->handle())->toThrow(RuntimeException::class)
        ->and(digestSentOn($this->workspace, $this->boss))->toBeNull();
});

test('a user removed after the job was queued gets nothing', function () {
    digestPendingPost(digestChannel());
    $job = new SendDailyDigest($this->boss, $this->workspace);
    $this->workspace->members()->detach($this->boss->id);

    $job->handle();

    Mail::assertNothingQueued();
});

test('a member whose account is another one gets nothing', function () {
    digestPendingPost(digestChannel());
    $this->boss->update(['account_id' => User::factory()->create()->account_id]);

    sendDigests();

    Mail::assertNothingQueued();
});

test('the queued email retries a failed delivery', function () {
    digestPendingPost(digestChannel());

    sendDigests();

    expect(sentDigests()->first()->tries)->toBe(3)
        ->and(sentDigests()->first()->backoff)->toBe(60);
});

test('a zone at a quarter hour gets the digest at its 07:00 exactly', function () {
    $this->boss->update(['timezone' => 'Asia/Kathmandu']);
    digestPendingPost(digestChannel());
    $this->travelTo(CarbonImmutable::now('Asia/Kathmandu')->addDay()->setTime(7, 0));
    $event = collect(app(Schedule::class)->events())->first(fn ($event) => str_contains((string) $event->command, 'digest:send-daily'));

    expect($event->isDue(app()))->toBeTrue();
    sendDigests();
    Mail::assertQueuedCount(1);
});

test('a member who stopped being the approver after the job was queued gets nothing', function () {
    // a failed post shows to any member, so only the approver check keeps the email back
    digestPost(digestChannel(), ['status' => PostStatus::Failed, 'publication_updated_at' => now()]);
    $job = new SendDailyDigest($this->boss, $this->workspace);
    $this->workspace->update(['idea_approver_email' => 'someone-else@example.com']);

    $job->handle();

    Mail::assertNothingQueued();
});

test('the command queues no job for a member of another account', function () {
    Queue::fake();
    $this->boss->update(['account_id' => User::factory()->create()->account_id]);

    sendDigests();

    Queue::assertNotPushed(SendDailyDigest::class);
});
