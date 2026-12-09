<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Caption\SaveContentPlanCaption;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Actions\ContentPlan\Module\Publish\PublishContentPlanItem;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\SocialAccount\Status;
use App\Jobs\ContentPlan\PublishContentPlanItemJob;
use App\Mail\ContentPlanPublishFailed;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake(config('filesystems.default'));
    Mail::fake();
    config(['content_plans.dry_run' => false]);
    // connecting a Page asks Facebook for its follower count: answered here, the tests fake the publishing calls
    Http::fake(['*followers_count*' => Http::response(['followers_count' => 0])]);

    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id, 'platform_user_id' => '1234', 'access_token' => 'secret-token']);
    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => $this->page->id,
        'name' => 'First Post',
        'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $this->brand->id,
        'month' => '2027-03-01',
    ]);

    $this->travelTo('2027-03-01 08:00:00');

    // a post that is ready: approved, with a caption and two images
    $this->ready = $this->plan->items()->create([
        'code' => 'P01', 'position' => 1, 'status' => ItemStatus::Approved, 'publish_at' => '2027-03-02 13:00:00',
        'pillar' => 'C1', 'hook' => 'Tiêu đề P01',
    ]);
    SaveContentPlanCaption::execute($this->ready, 'Caption P01', 'FirstPost', 'manual');
    StoreContentPlanImages::execute($this->plan, [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')], [], $this->ready);
    $this->ready->refresh();

    $this->noImages = $this->plan->items()->create([
        'code' => 'P02', 'position' => 2, 'status' => ItemStatus::Approved, 'publish_at' => '2027-03-05 13:00:00', 'hook' => 'Tiêu đề P02',
    ]);
});

function schedulePost($test, ContentPlanItem $item)
{
    return $test->actingAs($test->user)->post(route('app.content-plans.items.schedule', $item));
}

function runDue(): void
{
    foreach (PublishContentPlanItem::claimDue() as $id) {
        PublishContentPlanItem::execute(ContentPlanItem::query()->findOrFail($id));
    }
}

test('a ready post is scheduled, and one missing images, caption or a connected Page is refused with the reasons', function () {
    expect($this->ready->status)->toBe(ItemStatus::HasMedia);

    schedulePost($this, $this->ready)->assertSessionHasNoErrors();
    expect($this->ready->fresh()->status)->toBe(ItemStatus::Scheduled)
        ->and($this->ready->fresh()->scheduled_by)->toBe($this->user->id);

    schedulePost($this, $this->noImages)->assertSessionHasErrors('publish');
    expect($this->noImages->fresh()->status)->toBe(ItemStatus::Approved);

    $planned = $this->plan->items()->create(['code' => 'P03', 'position' => 3, 'status' => ItemStatus::Planned, 'publish_at' => '2027-03-09 13:00:00']);
    schedulePost($this, $planned)->assertSessionHasErrors('publish');
    expect(session('errors')->first('publish'))->toContain('chưa được sếp duyệt');

    $this->page->update(['status' => Status::TokenExpired]);
    ContentPlanItem::query()->whereKey($this->ready->id)->update(['status' => ItemStatus::HasMedia]);
    schedulePost($this, $this->ready->fresh())->assertSessionHasErrors('publish');
    $this->brand->update(['social_account_id' => null]);
    schedulePost($this, $this->ready->fresh())->assertSessionHasErrors('publish');

    $this->travelTo('2027-03-03 00:00:00');
    $this->brand->update(['social_account_id' => $this->page->id]);
    $this->page->update(['status' => Status::Connected]);
    schedulePost($this, $this->ready->fresh())->assertSessionHasErrors('publish');
});

test('the month is scheduled in one go for the ready posts only', function () {
    $this->actingAs($this->user)->post(route('app.content-plans.schedule', $this->plan))->assertSessionHasNoErrors();

    expect($this->ready->fresh()->status)->toBe(ItemStatus::Scheduled)
        ->and($this->noImages->fresh()->status)->toBe(ItemStatus::Approved);

    $this->actingAs($this->user)->post(route('app.content-plans.schedule', $this->plan))->assertSessionHasErrors('publish');
});

test('a scheduled post goes out at its time with its caption, hashtags and images, and its link is filled in', function () {
    Http::fake([
        '*/1234/photos' => Http::sequence()->push(['id' => 'photo-1'])->push(['id' => 'photo-2']),
        '*/1234/feed' => Http::response(['id' => '1234_999']),
    ]);
    schedulePost($this, $this->ready);

    // not yet due
    runDue();
    Http::assertNothingSent();

    $this->travelTo('2027-03-02 13:00:30');
    runDue();

    $item = $this->ready->fresh();

    expect($item->status)->toBe(ItemStatus::Published)
        ->and($item->post_url)->toBe('https://www.facebook.com/1234_999')
        ->and($item->published_at)->not->toBeNull();

    Http::assertSent(fn ($request) => str_ends_with($request->url(), '/1234/feed')
        && $request['message'] === "Caption P01\n\n#FirstPost"
        && str_contains($request['attached_media[0]'], 'photo-1')
        && str_contains($request['attached_media[1]'], 'photo-2')
        && $request['access_token'] === 'secret-token');

    // published once: a later run does nothing
    runDue();
    Http::assertSentCount(3);
});

test('a single image is published as a photo post', function () {
    Http::fake(['*/1234/photos' => Http::response(['id' => 'p', 'post_id' => '1234_5'])]);
    $this->ready->images()->first()->delete();
    schedulePost($this, $this->ready->fresh());

    $this->travelTo('2027-03-02 13:01:00');
    runDue();

    expect($this->ready->fresh()->post_url)->toBe('https://www.facebook.com/1234_5');
    Http::assertSent(fn ($request) => $request['message'] === "Caption P01\n\n#FirstPost" && str_contains($request['url'], 'medias/content-plans/'));
});

test('a failed try is repeated twice with a wait, then the post fails and the person who scheduled it is emailed', function () {
    $working = false;
    Http::fake(function ($request) use (&$working) {
        if (! $working) {
            return Http::response(['error' => ['message' => 'Temporary problem', 'code' => 2]], 500);
        }

        return str_ends_with($request->url(), '/feed') ? Http::response(['id' => '1234_7']) : Http::response(['id' => 'photo']);
    });
    schedulePost($this, $this->ready);
    $this->travelTo('2027-03-02 13:00:30');

    runDue();
    $item = $this->ready->fresh();
    expect($item->status)->toBe(ItemStatus::Scheduled)
        ->and($item->publish_attempts)->toBe(1)
        ->and($item->publish_error)->toContain('Temporary problem');

    // inside the wait nothing is tried
    $this->travel(2)->minutes();
    runDue();
    expect($this->ready->fresh()->publish_attempts)->toBe(1);

    $this->travel(5)->minutes();
    runDue();
    expect($this->ready->fresh()->publish_attempts)->toBe(2)
        ->and($this->ready->fresh()->status)->toBe(ItemStatus::Scheduled);
    Mail::assertNothingQueued();

    $this->travel(16)->minutes();
    runDue();

    $item = $this->ready->fresh();
    expect($item->status)->toBe(ItemStatus::Failed)
        ->and($item->publish_attempts)->toBe(3);

    Mail::assertQueued(ContentPlanPublishFailed::class, fn ($mail) => $mail->hasTo($this->user->email) && $mail->itemId === $item->id);

    // the person can publish it again
    $working = true;
    $this->actingAs($this->user)->post(route('app.content-plans.items.retry', $item))->assertSessionHasNoErrors();
    runDue();

    expect($item->fresh()->status)->toBe(ItemStatus::Published)->and($item->fresh()->post_url)->toBe('https://www.facebook.com/1234_7');
});

test('an expired token fails at once without further tries', function () {
    Http::fake(['*' => Http::response(['error' => ['message' => 'Error validating access token', 'code' => 190]], 400)]);
    schedulePost($this, $this->ready);
    $this->travelTo('2027-03-02 13:00:30');

    runDue();

    expect($this->ready->fresh()->status)->toBe(ItemStatus::Failed)
        ->and($this->ready->fresh()->publish_attempts)->toBe(1)
        ->and($this->ready->fresh()->publish_error)->not->toContain('secret-token');
    Mail::assertQueued(ContentPlanPublishFailed::class);
});

test('dry run publishes nothing to Facebook but fills in a marked link', function () {
    config(['content_plans.dry_run' => true]);
    Http::fake();
    schedulePost($this, $this->ready);
    $this->travelTo('2027-03-02 13:00:30');

    runDue();

    expect($this->ready->fresh()->status)->toBe(ItemStatus::Published)
        ->and($this->ready->fresh()->post_url)->toContain('dry-run');
    Http::assertNothingSent();
});

test('a post taken out of the schedule is not published, and the command queues each due post once', function () {
    Queue::fake();
    schedulePost($this, $this->ready);
    $this->actingAs($this->user)->delete(route('app.content-plans.items.unschedule', $this->ready))->assertSessionHasNoErrors();
    expect($this->ready->fresh()->status)->toBe(ItemStatus::HasMedia);

    schedulePost($this, $this->ready->fresh());
    $this->travelTo('2027-03-02 13:00:30');

    $this->artisan('content-plans:publish-due')->assertSuccessful();
    $this->artisan('content-plans:publish-due')->assertSuccessful();

    Queue::assertPushed(PublishContentPlanItemJob::class, 1);
});

test('the page props tell what is missing, what is scheduled and the link once published', function () {
    schedulePost($this, $this->ready);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page
            ->where('plan.progress.scheduled', 1)
            ->where('plan.publish.ready', 0)
            ->where('plan.publish.page', $this->page->accountDisplayName())
            ->where('plan.groups.0.items.0.status', 'scheduled')
            ->where('plan.groups.0.items.1.publish.problems.0', fn ($problem) => str_contains($problem, 'ảnh') || str_contains($problem, 'nội dung')));
});

test('another workspace cannot schedule or cancel a post', function () {
    $stranger = User::factory()->create();
    $stranger->update(['current_workspace_id' => Workspace::factory()->create(['user_id' => $stranger->id])->id]);

    $this->actingAs($stranger)->post(route('app.content-plans.items.schedule', $this->ready))->assertNotFound();
    $this->actingAs($stranger)->post(route('app.content-plans.schedule', $this->plan))->assertNotFound();
    $this->actingAs($stranger)->delete(route('app.content-plans.items.unschedule', $this->ready))->assertNotFound();
});
