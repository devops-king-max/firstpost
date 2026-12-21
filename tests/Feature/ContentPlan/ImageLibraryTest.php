<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Image\ParseImageFileName;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

const LIBRARY_TZ = 'Asia/Ho_Chi_Minh';

/**
 * The file name the team gives a design: LX-P17_T4-03-02_19h.png for a post of that brand at that local date and hour.
 */
function libraryName(string $prefix, string $code, CarbonImmutable $local, string $suffix = '.png', ?int $minute = null): string
{
    $weekday = $local->dayOfWeekIso === 7 ? 'CN' : 'T'.($local->dayOfWeekIso + 1);
    $time = $minute === null ? "{$local->hour}h" : sprintf('%dh%02d', $local->hour, $minute);

    return sprintf('%s-%s_%s-%s_%s%s', $prefix, $code, $weekday, $local->format('d-m'), $time, $suffix);
}

function libraryPost(ContentPlan $plan, string $code, CarbonImmutable $local, ItemStatus $status = ItemStatus::Approved): ContentPlanItem
{
    return $plan->items()->create([
        'code' => $code, 'position' => (int) substr($code, 1), 'status' => $status,
        'publish_at' => $local->utc(), 'pillar' => 'C1', 'hook' => "Hook {$code}",
    ]);
}

function libraryUpload($test, array $files, array $paths = [])
{
    return $test->actingAs($test->user)->postJson(route('app.content-plans.images.upload'), [
        'files' => $files,
        'paths' => $paths,
    ]);
}

beforeEach(function () {
    Storage::fake(config('filesystems.default'));

    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->fp = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'First Post', 'timezone' => LIBRARY_TZ, 'pillars' => []]);
    $this->lx = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'Luxe Hotel', 'timezone' => LIBRARY_TZ, 'pillars' => []]);

    $month = CarbonImmutable::now(LIBRARY_TZ)->addMonthNoOverflow()->startOfMonth();
    $this->month = $month;
    $this->fpPlan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->fp->id, 'month' => $month->toDateString()]);
    $this->lxPlan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->lx->id, 'month' => $month->toDateString()]);

    // both brands reuse P01, on different days and hours
    $this->fpP01 = libraryPost($this->fpPlan, 'P01', $month->addDays(7)->setTime(20, 0));
    $this->lxP01 = libraryPost($this->lxPlan, 'P01', $month->addDays(8)->setTime(19, 0));
    $this->lxP17 = libraryPost($this->lxPlan, 'P17', $month->addDays(2)->setTime(19, 0));
    $this->lxP18 = libraryPost($this->lxPlan, 'P18', $month->addDays(6)->setTime(10, 0));
});

test('the parser reads the team naming, in any case, with minutes, slides and either separator', function (string $name, array $expected) {
    expect(ParseImageFileName::parse($name))->toMatchArray($expected);
})->with([
    'standard' => ['LX-P17_T4-03-02_19h.png', ['prefix' => 'lx', 'code' => 'p17', 'weekday' => 3, 'day' => 3, 'month' => 2, 'hour' => 19, 'minute' => null, 'slide' => null]],
    'sunday' => ['LX-P18_CN-07-02_10h.png', ['prefix' => 'lx', 'code' => 'p18', 'weekday' => 7, 'day' => 7, 'month' => 2, 'hour' => 10]],
    'minutes' => ['FP-P01_T2-08-12_20h30.jpg', ['prefix' => 'fp', 'code' => 'p01', 'weekday' => 1, 'hour' => 20, 'minute' => 30]],
    'slide' => ['LX-P17_T4-03-02_19h_slide-2.png', ['code' => 'p17', 'hour' => 19, 'slide' => 2]],
    'dashes and lowercase' => ['lx-p17-t4-03-02-19h-slide1.PNG', ['prefix' => 'lx', 'code' => 'p17', 'slide' => 1]],
    'with folders' => ['Thang2/LX-P17_T4-03-02_19h.png', ['prefix' => 'lx', 'code' => 'p17']],
    'no prefix' => ['P17_T4-03-02_19h.png', ['prefix' => null, 'code' => 'p17', 'day' => 3]],
]);

test('names that are not in the format give nothing', function (string $name) {
    expect(ParseImageFileName::parse($name))->toBeNull();
})->with(['logo.png', 'P01.png', 'IMG_2031.jpg', 'LX-P17_T9-03-02_19h.png', 'LX-P17_T4-32-02_19h.png', 'LX-P17_T4-03-13_19h.png', 'LX-P17_T4-31-02_19h.png', 'LX-P17_T4-31-04_19h.png', 'LX-P17_T4-03-02_25h.png', 'LX-P17_T4-03-02_19h75.png', '']);

test('each image finds the post of its brand by day and hour, though both brands share codes', function () {
    $fpName = libraryName('FP', 'P01', $this->month->addDays(7)->setTime(20, 0));
    $lxName = libraryName('LX', 'P01', $this->month->addDays(8)->setTime(19, 0));

    $response = libraryUpload($this, [UploadedFile::fake()->image($fpName), UploadedFile::fake()->image($lxName)])->assertOk();

    expect($this->fpP01->images()->sole()->original_name)->toBe($fpName)
        ->and($this->lxP01->images()->sole()->original_name)->toBe($lxName)
        ->and($response->json('loose'))->toBe([])
        ->and(collect($response->json('attached'))->pluck('brand', 'code')->all())->toBe(['P01' => 'Luxe Hotel'])
        ->and(collect($response->json('attached'))->sum('count'))->toBe(2);

    $image = $this->lxP01->images()->sole();
    expect($image->workspace_id)->toBe($this->workspace->id)
        ->and($image->content_plan_id)->toBe($this->lxPlan->id)
        ->and($this->lxP01->fresh()->status)->toBe(ItemStatus::Approved);
});

test('a name finds its post even when its code is mistyped, as long as the day and hour are unique', function () {
    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P99', $this->month->addDays(2)->setTime(19, 0)))])->assertOk();

    expect($this->lxP17->images()->count())->toBe(1);
});

test('the minutes of a name narrow the hour', function () {
    $half = libraryPost($this->lxPlan, 'P30', $this->month->addDays(12)->setTime(9, 30));
    $full = libraryPost($this->lxPlan, 'P31', $this->month->addDays(12)->setTime(9, 0));
    $local = $this->month->addDays(12)->setTime(9, 0);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P30', $local, '.png', 30))])->assertOk();

    expect($half->images()->count())->toBe(1)->and($full->images()->count())->toBe(0);
});

test('the code tells two posts of the same hour apart', function () {
    $local = $this->month->addDays(15)->setTime(18, 0);
    $fpPost = libraryPost($this->fpPlan, 'P05', $local);
    $lxPost = libraryPost($this->lxPlan, 'P07', $local);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P07', $local))])->assertOk();

    expect($lxPost->images()->count())->toBe(1)->and($fpPost->images()->count())->toBe(0);
});

test('two brands at the same day, hour and code leave the image waiting, never guessed', function () {
    $local = $this->month->addDays(20)->setTime(21, 0);
    $fpPost = libraryPost($this->fpPlan, 'P09', $local);
    $lxPost = libraryPost($this->lxPlan, 'P09', $local);

    $response = libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P09', $local))])->assertOk();

    expect($response->json('loose'))->toHaveCount(1)
        ->and($fpPost->images()->count() + $lxPost->images()->count())->toBe(0)
        ->and(ContentPlanImage::query()->whereNull('content_plan_item_id')->sole()->content_plan_id)->toBeNull();
});

test('the prefix of images already attached to a brand settles an otherwise ambiguous image on a match again', function () {
    $local = $this->month->addDays(20)->setTime(21, 0);
    $fpPost = libraryPost($this->fpPlan, 'P09', $local);
    $lxPost = libraryPost($this->lxPlan, 'P09', $local);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P09', $local))])->assertOk();
    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P17', $this->month->addDays(2)->setTime(19, 0)))])->assertOk();

    $this->actingAs($this->user)->post(route('app.content-plans.images.rematch'))->assertRedirect();

    expect($lxPost->images()->count())->toBe(1)
        ->and($fpPost->images()->count())->toBe(0)
        ->and(ContentPlanImage::query()->whereNull('content_plan_item_id')->count())->toBe(0);
});

test('a brand whose name initials are the prefix wins an ambiguous image', function () {
    $local = $this->month->addDays(21)->setTime(8, 0);
    libraryPost($this->fpPlan, 'P09', $local);
    $lxPost = libraryPost($this->lxPlan, 'P09', $local);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LH', 'P09', $local))])->assertOk();

    expect($lxPost->images()->count())->toBe(1);
});

test('slides take their positions in slide order, whichever way they arrive', function () {
    $local = $this->month->addDays(2)->setTime(19, 0);

    libraryUpload($this, [
        UploadedFile::fake()->image(libraryName('LX', 'P17', $local, '_slide-2.png')),
        UploadedFile::fake()->image(libraryName('LX', 'P17', $local, '_slide-3.png')),
    ])->assertOk();
    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P17', $local, '_slide-1.png'))])->assertOk();

    expect($this->lxP17->images()->get()->map(fn ($image) => ParseImageFileName::parse($image->original_name)['slide'])->all())->toBe([1, 2, 3])
        ->and($this->lxP17->images()->pluck('position')->all())->toBe([1, 2, 3]);
});

test('a folder and code still work as a fallback, and the brand named in the path settles shared codes', function () {
    $response = libraryUpload($this, [
        UploadedFile::fake()->image('1.png'),
        UploadedFile::fake()->image('2.png'),
    ], ['LuxeHotel-Thang/P01/1.png', 'Random/P01/2.png'])->assertOk();

    expect($this->lxP01->images()->count())->toBe(1)
        ->and($this->fpP01->images()->count())->toBe(0)
        ->and($response->json('loose'))->toBe(['Random/P01/2.png']);
});

test('an upload that matches nothing is kept in the library with no plan', function () {
    $response = libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();

    $image = ContentPlanImage::query()->sole();

    expect($response->json('loose'))->toBe(['logo.png'])
        ->and($image->workspace_id)->toBe($this->workspace->id)
        ->and($image->content_plan_id)->toBeNull()
        ->and($image->content_plan_item_id)->toBeNull();
    Storage::disk(config('filesystems.default'))->assertExists($image->path);
});

test('a published post takes no image: it waits', function () {
    $local = $this->month->addDays(25)->setTime(7, 0);
    $post = libraryPost($this->lxPlan, 'P40', $local, ItemStatus::Published);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P40', $local))])->assertOk();

    expect($post->images()->count())->toBe(0)->and(ContentPlanImage::query()->whereNull('content_plan_item_id')->count())->toBe(1);
});

test('match again attaches the waiting images once their post has the day and hour', function () {
    $local = $this->month->addDays(22)->setTime(16, 0);
    $late = libraryPost($this->lxPlan, 'P50', $this->month->addDays(23)->setTime(16, 0));
    $name = libraryName('LX', 'P50', $local);

    libraryUpload($this, [UploadedFile::fake()->image($name)])->assertOk();
    expect(ContentPlanImage::query()->whereNull('content_plan_item_id')->count())->toBe(1);

    $late->update(['publish_at' => $local->utc()]);

    $this->actingAs($this->user)->post(route('app.content-plans.images.rematch'))->assertRedirect();

    expect($late->images()->sole()->original_name)->toBe($name)
        ->and($late->images()->sole()->content_plan_id)->toBe($this->lxPlan->id)
        ->and(ContentPlanImage::query()->whereNull('content_plan_item_id')->count())->toBe(0);
});

test('the library page lists the images by brand and month, and the posts that can take more', function () {
    $local = $this->month->addDays(2)->setTime(19, 0);
    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P17', $local)), UploadedFile::fake()->image('logo.png')])->assertOk();
    libraryPost($this->fpPlan, 'P60', $this->month->addDays(26)->setTime(7, 0), ItemStatus::Published);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.images.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('content-plans/Images')
            ->where('counts', ['total' => 2, 'waiting' => 1])
            ->has('groups', 2)
            ->where('groups.0.month', null)
            ->where('groups.0.images.0.name', 'logo.png')
            ->where('groups.1.brand', 'Luxe Hotel')
            ->where('groups.1.month', $this->month->format('Y-m'))
            ->where('groups.1.images.0.item.code', 'P17')
            ->where('groups.1.images.0.item.at', $local->format('d/m H:i'))
            ->has('posts', 4));
});

test('the empty library renders', function () {
    $this->actingAs($this->user)
        ->get(route('app.content-plans.images.index'))
        ->assertInertia(fn ($page) => $page->where('counts', ['total' => 0, 'waiting' => 0])->has('groups', 0));
});

test('an image is attached to a post, detached and deleted from the library', function () {
    libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();
    $image = ContentPlanImage::query()->sole();

    $this->actingAs($this->user)->patch(route('app.content-plans.images.move', $image), ['item_id' => $this->lxP18->id])->assertRedirect();

    $image->refresh();
    expect($image->content_plan_item_id)->toBe($this->lxP18->id)->and($image->content_plan_id)->toBe($this->lxPlan->id);

    $this->actingAs($this->user)->patch(route('app.content-plans.images.move', $image), ['item_id' => null])->assertRedirect();

    $image->refresh();
    expect($image->content_plan_item_id)->toBeNull();

    $this->actingAs($this->user)->delete(route('app.content-plans.images.destroy', $image))->assertRedirect();

    expect(ContentPlanImage::query()->count())->toBe(0);
    Storage::disk(config('filesystems.default'))->assertMissing($image->path);
});

test('another workspace cannot attach, detach, delete or fill from the library', function () {
    libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();
    $image = ContentPlanImage::query()->sole();

    $stranger = User::factory()->create();
    $strangerWorkspace = Workspace::factory()->create(['user_id' => $stranger->id]);
    $stranger->update(['current_workspace_id' => $strangerWorkspace->id]);

    $this->actingAs($stranger)->patch(route('app.content-plans.images.move', $image), ['item_id' => null])->assertNotFound();
    $this->actingAs($stranger)->delete(route('app.content-plans.images.destroy', $image))->assertNotFound();

    // and an image of the stranger cannot be sent to a post of this workspace
    $theirs = ContentPlanImage::query()->create([
        'workspace_id' => $strangerWorkspace->id, 'content_plan_id' => null, 'content_plan_item_id' => null, 'position' => 1,
        'disk' => config('filesystems.default'), 'path' => 'medias/content-plans/x.png', 'original_name' => 'x.png', 'mime_type' => 'image/png', 'size' => 1,
    ]);
    $this->actingAs($stranger)->patch(route('app.content-plans.images.move', $theirs), ['item_id' => $this->lxP18->id])->assertNotFound();

    expect(ContentPlanImage::query()->count())->toBe(2)->and($theirs->fresh()->content_plan_item_id)->toBeNull();

    // the library of the stranger shows nothing of ours, and their upload never reaches our posts
    $this->actingAs($stranger)->get(route('app.content-plans.images.index'))
        ->assertInertia(fn ($page) => $page->where('counts.total', 1)->has('posts', 0));
    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P17', $this->month->addDays(2)->setTime(19, 0)))])->assertOk();
    $this->actingAs($stranger)->post(route('app.content-plans.images.upload'), ['files' => [UploadedFile::fake()->image(libraryName('LX', 'P18', $this->month->addDays(6)->setTime(10, 0)))]], ['Accept' => 'application/json'])->assertOk();

    expect($this->lxP18->images()->count())->toBe(0);
});

test('a post that already holds the most images refuses another by hand', function () {
    libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();
    $image = ContentPlanImage::query()->sole();

    foreach (range(1, 30) as $position) {
        ContentPlanImage::query()->create([
            'workspace_id' => $this->workspace->id, 'content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $this->lxP18->id, 'position' => $position,
            'disk' => config('filesystems.default'), 'path' => "medias/content-plans/{$position}.png", 'original_name' => "{$position}.png", 'mime_type' => 'image/png', 'size' => 1,
        ]);
    }

    $this->actingAs($this->user)->patch(route('app.content-plans.images.move', $image), ['item_id' => $this->lxP18->id])->assertSessionHasErrors('images');
});

test('a name already in the library, in any case, or twice in one upload is not uploaded again', function () {
    $name = libraryName('LX', 'P17', $this->month->addDays(2)->setTime(19, 0));
    libraryUpload($this, [UploadedFile::fake()->image($name)])->assertOk();

    $response = libraryUpload($this, [
        UploadedFile::fake()->image(strtolower($name)),
        UploadedFile::fake()->image('logo.png'),
        UploadedFile::fake()->image('LOGO.png'),
    ])->assertOk();

    expect($response->json('duplicates'))->toBe([strtolower($name), 'LOGO.png'])
        ->and($response->json('loose'))->toBe(['logo.png'])
        ->and(ContentPlanImage::query()->pluck('original_name')->sort()->values()->all())->toBe([$name, 'logo.png'])
        ->and($this->lxP17->images()->count())->toBe(1);
    expect(Storage::disk(config('filesystems.default'))->allFiles())->toHaveCount(2);
});

test('the upload to one post refuses a name the library already has', function () {
    libraryUpload($this, [UploadedFile::fake()->image('cover.png')])->assertOk();

    $response = $this->actingAs($this->user)->post(
        route('app.content-plans.images.store', $this->lxPlan),
        ['files' => [UploadedFile::fake()->image('cover.png')], 'item_id' => $this->lxP18->id],
        ['Accept' => 'application/json'],
    )->assertOk();

    expect($response->json('duplicates'))->toBe(['cover.png'])
        ->and($this->lxP18->images()->count())->toBe(0)
        ->and(ContentPlanImage::query()->count())->toBe(1);
});

test('several images picked in the library are deleted at once, except those of a published post', function () {
    libraryUpload($this, [
        UploadedFile::fake()->image('one.png'),
        UploadedFile::fake()->image('two.png'),
        UploadedFile::fake()->image(libraryName('LX', 'P18', $this->month->addDays(6)->setTime(10, 0))),
        UploadedFile::fake()->image('kept.png'),
    ])->assertOk();
    $images = ContentPlanImage::query()->get()->keyBy('original_name');
    $attached = $images->first(fn (ContentPlanImage $image): bool => $image->content_plan_item_id !== null);

    $published = libraryPost($this->lxPlan, 'P41', $this->month->addDays(26)->setTime(8, 0), ItemStatus::Published);
    $locked = ContentPlanImage::query()->create([
        'workspace_id' => $this->workspace->id, 'content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $published->id, 'position' => 1,
        'disk' => config('filesystems.default'), 'path' => 'medias/content-plans/sent.png', 'original_name' => 'sent.png', 'mime_type' => 'image/png', 'size' => 1,
    ]);

    $this->actingAs($this->user)
        ->delete(route('app.content-plans.images.destroy-many'), ['ids' => [$images['one.png']->id, $images['two.png']->id, $attached->id, $locked->id]])
        ->assertRedirect();

    expect(ContentPlanImage::query()->pluck('original_name')->sort()->values()->all())->toBe(['kept.png', 'sent.png'])
        ->and($this->lxP18->images()->count())->toBe(0);
});

test('a delete of several images touches only the current workspace and needs a pick', function () {
    libraryUpload($this, [UploadedFile::fake()->image('ours.png')])->assertOk();
    $ours = ContentPlanImage::query()->sole();

    $stranger = User::factory()->create();
    $strangerWorkspace = Workspace::factory()->create(['user_id' => $stranger->id]);
    $stranger->update(['current_workspace_id' => $strangerWorkspace->id]);

    $this->actingAs($stranger)->delete(route('app.content-plans.images.destroy-many'), ['ids' => [$ours->id]])->assertRedirect();
    $this->actingAs($this->user)->delete(route('app.content-plans.images.destroy-many'), ['ids' => []])->assertSessionHasErrors('ids');

    expect($ours->fresh())->not->toBeNull();
});
