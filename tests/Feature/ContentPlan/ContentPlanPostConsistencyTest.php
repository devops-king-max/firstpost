<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Caption\SaveContentPlanCaption;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Actions\ContentPlan\Module\Publish\PostForContentPlanItem;
use App\Actions\ContentPlan\Module\Publish\ScheduleContentPlanItem;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Post\PublishStatus;
use App\Enums\Post\Status as PostStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake(config('filesystems.default'));
    Mail::fake();
    config(['content_plans.dry_run' => false]);
    Http::fake(['*followers_count*' => Http::response(['followers_count' => 0])]);

    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id, 'platform_user_id' => '1234', 'access_token' => 'secret-token']);
    $brand = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'social_account_id' => $page->id, 'name' => 'First Post', 'pillars' => [['code' => 'C1', 'name' => 'X', 'color' => '#D9E1F2']]]);
    $this->plan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $brand->id, 'month' => '2027-03-01']);

    $this->travelTo('2027-03-01 08:00:00');

    ContentPlanItem::withoutEvents(function () {
        $this->item = $this->plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::Approved, 'publish_at' => '2027-03-02 13:00:00', 'pillar' => 'C1', 'hook' => 'H']);
        SaveContentPlanCaption::execute($this->item, 'Caption P01', 'FirstPost', 'manual');
        StoreContentPlanImages::execute($this->plan, [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')], [], $this->item);
        $this->item->refresh();
    });
});

function scheduledItem($test): ContentPlanItem
{
    $test->actingAs($test->user)->post(route('app.content-plans.items.schedule', $test->item))->assertSessionHasNoErrors();

    return $test->item->fresh();
}

test('deleting an item removes its unsent post', function () {
    $item = scheduledItem($this);
    $postId = $item->post_id;
    expect(Post::query()->find($postId))->not->toBeNull();

    $this->actingAs($this->user)->delete(route('app.content-plans.items.destroy', $item))->assertSessionHasNoErrors();
    expect(ContentPlanItem::query()->find($item->id))->toBeNull()
        ->and(Post::query()->find($postId))->toBeNull();

});

test('deleting an item is refused while its post publishes, and keeps a post that went out', function () {
    $item = scheduledItem($this);
    Post::query()->whereKey($item->post_id)->update(['status' => PostStatus::Publishing]);
    $this->actingAs($this->user)->delete(route('app.content-plans.items.destroy', $item))->assertSessionHasErrors('publish');
    expect(ContentPlanItem::query()->find($item->id))->not->toBeNull()
        ->and(Post::query()->find($item->post_id))->not->toBeNull();

    // gone out: the post stays
    Post::query()->whereKey($item->post_id)->update(['status' => PostStatus::Published, 'publish_status' => PublishStatus::Published]);
    $this->actingAs($this->user)->delete(route('app.content-plans.items.destroy', $item))->assertSessionHasNoErrors();
    expect(ContentPlanItem::query()->find($item->id))->toBeNull()
        ->and(Post::query()->find($item->post_id))->not->toBeNull();
});

test('editing a scheduled item updates its unsent post', function () {
    $item = scheduledItem($this);
    $post = Post::query()->findOrFail($item->post_id);
    expect($post->ownedMedia()->count())->toBe(2);

    SaveContentPlanCaption::execute($item, 'New caption', 'FirstPost', 'manual');
    $this->actingAs($this->user)->patch(route('app.content-plans.items.update', $item), ['field' => 'publish_at', 'value' => '2027-03-04T10:00'])->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->content)->toContain('New caption')
        ->and($post->scheduled_at->equalTo($item->fresh()->publish_at))->toBeTrue()
        ->and($post->status)->toBe(PostStatus::Scheduled)
        ->and($item->fresh()->status)->toBe(ItemStatus::Scheduled);

    // image added, then one removed: the post's media follows
    $this->actingAs($this->user)->postJson(route('app.content-plans.images.store', $this->plan), ['files' => [UploadedFile::fake()->image('c.jpg')], 'item_id' => $item->id])->assertOk();
    expect($post->ownedMedia()->count())->toBe(3);

    $image = $item->fresh()->images()->first();
    $this->actingAs($this->user)->delete(route('app.content-plans.images.destroy', $image))->assertSessionHasNoErrors();
    expect($post->ownedMedia()->count())->toBe(2);
});

test('a failed post gets its current images when it is retried', function () {
    $item = scheduledItem($this);
    $post = Post::query()->findOrFail($item->post_id);
    $post->forceFill(['status' => PostStatus::Failed])->save();
    expect($item->fresh()->status)->toBe(ItemStatus::Failed);

    $this->actingAs($this->user)->postJson(route('app.content-plans.images.store', $this->plan), ['files' => [UploadedFile::fake()->image('c.jpg')], 'item_id' => $item->id]);
    expect($post->ownedMedia()->count())->toBe(2);

    $this->actingAs($this->user)->post(route('app.content-plans.items.retry', $item))->assertSessionHasNoErrors();
    expect($post->ownedMedia()->count())->toBe(3)
        ->and($post->fresh()->status)->toBe(PostStatus::Scheduled);
});

test('a post that cannot be created leaves the item unscheduled', function () {
    $this->item->images()->first()->update(['path' => 'missing/file.jpg']);

    try {
        ScheduleContentPlanItem::execute($this->item->fresh(), $this->user);
    } catch (Throwable) {
        // the missing image makes the post fail
    }

    expect($this->item->fresh()->status)->toBe(ItemStatus::HasMedia)
        ->and($this->item->fresh()->post_id)->toBeNull()
        ->and(Post::query()->count())->toBe(0);
});

test('scheduling the same item twice creates one post', function () {
    $stale = ContentPlanItem::query()->findOrFail($this->item->id);
    $first = ContentPlanItem::query()->findOrFail($this->item->id);

    $one = PostForContentPlanItem::schedule($first, $this->user);
    $two = PostForContentPlanItem::schedule($stale, $this->user);

    expect($two->id)->toBe($one->id)
        ->and(Post::query()->count())->toBe(1);
});

test('the status cannot be set by hand to scheduled, published or failed', function () {
    foreach ([ItemStatus::Scheduled, ItemStatus::Published, ItemStatus::Failed] as $status) {
        $this->actingAs($this->user)->patch(route('app.content-plans.items.update', $this->item), ['field' => 'status', 'value' => $status->value])->assertSessionHasErrors('value');
    }

    expect($this->item->fresh()->status)->toBe(ItemStatus::HasMedia);
});

test('a refused retry leaves the failed post as it is', function () {
    $item = scheduledItem($this);
    $post = Post::query()->findOrFail($item->post_id);
    $post->forceFill(['status' => PostStatus::Failed])->save();
    $item->refresh()->images()->get()->each->delete();

    $this->actingAs($this->user)->post(route('app.content-plans.items.retry', $item))->assertSessionHasErrors('publish');

    expect($item->fresh()->status)->toBe(ItemStatus::Failed)
        ->and($post->fresh()->status)->toBe(PostStatus::Failed);
});

test('schedule all reports the items it could not schedule instead of failing midway', function () {
    ContentPlanItem::withoutEvents(function () {
        $second = $this->plan->items()->create(['code' => 'P02', 'position' => 2, 'status' => ItemStatus::Approved, 'publish_at' => '2027-03-05 13:00:00', 'hook' => 'H2']);
        SaveContentPlanCaption::execute($second, 'Caption P02', 'FirstPost', 'manual');
        StoreContentPlanImages::execute($this->plan, [UploadedFile::fake()->image('d.jpg')], [], $second);
    });
    $this->item->images()->first()->update(['path' => 'missing/file.jpg']);

    $this->actingAs($this->user)->post(route('app.content-plans.schedule', $this->plan))->assertSessionHasErrors('publish');

    expect($this->item->fresh()->status)->toBe(ItemStatus::HasMedia)
        ->and($this->plan->items()->where('code', 'P02')->first()->status)->toBe(ItemStatus::Scheduled);
});

test('a scheduled item that loses all its images goes back to a draft instead of publishing without them', function () {
    $item = scheduledItem($this);
    $post = Post::query()->findOrFail($item->post_id);

    $item->images->each(fn ($image) => $this->actingAs($this->user)->delete(route('app.content-plans.images.destroy', $image))->assertSessionHasNoErrors());

    expect($post->refresh()->status)->toBe(PostStatus::Draft)
        ->and($item->fresh()->status)->toBe(ItemStatus::Written);
});
