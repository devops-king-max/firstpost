<?php

declare(strict_types=1);

use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia;

function reminderPost(ContentPlan $plan, string $code, CarbonImmutable $at, ItemStatus $status = ItemStatus::Approved): ContentPlanItem
{
    return $plan->items()->create(['code' => $code, 'position' => (int) substr($code, 1), 'status' => $status, 'publish_at' => $at->utc()]);
}

function reminderImage(ContentPlan $plan, ?ContentPlanItem $item = null): ContentPlanImage
{
    return ContentPlanImage::query()->create([
        'workspace_id' => $plan->workspace_id, 'content_plan_id' => $item?->content_plan_id, 'content_plan_item_id' => $item?->id,
        'position' => 0, 'disk' => 'local', 'path' => 'x/'.uniqid().'.png', 'original_name' => uniqid().'.png', 'mime_type' => 'image/png', 'size' => 10,
    ]);
}

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'Luxe Hotel', 'timezone' => 'Asia/Ho_Chi_Minh', 'pillars' => []]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->brand->id,
        'month' => CarbonImmutable::now('UTC')->startOfMonth()->toDateString(),
    ]);
});

function reminderProp($test)
{
    $reminder = null;

    $test->actingAs($test->user)->get(route('app.content-plans.index', ['brand' => $test->brand->id]))
        ->assertOk()
        ->assertInertia(function (AssertableInertia $page) use (&$reminder): void {
            $reminder = $page->toArray()['props']['imageReminder'];
        });

    return $reminder;
}

test('there is no reminder when every post due soon has an image', function () {
    $post = reminderPost($this->plan, 'P01', CarbonImmutable::now()->addDays(2));
    reminderImage($this->plan, $post);

    expect(reminderProp($this))->toBeNull();
});

test('there is no reminder without any post', function () {
    expect(reminderProp($this))->toBeNull();
});

test('posts due soon without an image are counted and the soonest is named without waiting images', function () {
    reminderPost($this->plan, 'P02', CarbonImmutable::now()->addDays(5));
    reminderPost($this->plan, 'P01', CarbonImmutable::now()->addDays(2));

    $reminder = reminderProp($this);

    expect($reminder['count'])->toBe(2)
        ->and($reminder['soonest']['code'])->toBe('P01')
        ->and($reminder['soonest']['brand'])->toBe('Luxe Hotel')
        ->and($reminder['waiting_images'])->toBe(0);
});

test('waiting images are counted when the library holds some', function () {
    reminderPost($this->plan, 'P01', CarbonImmutable::now()->addDay());
    reminderImage($this->plan);
    reminderImage($this->plan);
    reminderImage($this->plan, reminderPost($this->plan, 'P02', CarbonImmutable::now()->addDays(20)));

    expect(reminderProp($this)['waiting_images'])->toBe(2);
});

test('published posts, far-away posts and past posts are ignored', function () {
    reminderPost($this->plan, 'P01', CarbonImmutable::now()->addDays(2), ItemStatus::Published);
    reminderPost($this->plan, 'P02', CarbonImmutable::now()->addDays(8));
    reminderPost($this->plan, 'P03', CarbonImmutable::now()->subDay());
    reminderPost($this->plan, 'P04', CarbonImmutable::now()->addDays(2), ItemStatus::AiDraft);

    expect(reminderProp($this))->toBeNull();
});

test('another workspace is ignored', function () {
    $other = Workspace::factory()->create();
    $brand = BrandProfile::query()->create(['workspace_id' => $other->id, 'name' => 'Other', 'pillars' => []]);
    $plan = ContentPlan::query()->create(['workspace_id' => $other->id, 'brand_profile_id' => $brand->id, 'month' => CarbonImmutable::now('UTC')->startOfMonth()->toDateString()]);
    reminderPost($plan, 'P01', CarbonImmutable::now()->addDay());
    reminderImage($plan);

    expect(reminderProp($this))->toBeNull();

    reminderPost($this->plan, 'P01', CarbonImmutable::now()->addDay());

    expect(reminderProp($this)['waiting_images'])->toBe(0);
});

test('the soonest post is shown in the time zone of its brand', function () {
    $this->brand->update(['timezone' => 'America/New_York']);
    $at = CarbonImmutable::now('America/New_York')->addDays(3)->setTime(19, 0);
    reminderPost($this->plan, 'P01', $at);

    $weekday = $at->dayOfWeek === 0 ? 'CN' : 'T'.($at->dayOfWeek + 1);

    expect(reminderProp($this)['soonest']['publish_cell'])->toBe("{$weekday} {$at->format('d/m')} · 19h");
});
