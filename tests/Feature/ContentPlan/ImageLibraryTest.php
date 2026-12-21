<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Image\ParseImageFileName;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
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
            ->has('images.data', 2)
            ->where('images.data.0.name', 'logo.png')
            ->where('images.data.0.group.key', 'unsorted')
            ->where('images.data.0.group.month', null)
            ->where('images.data.1.group.brand', 'Luxe Hotel')
            ->where('images.data.1.group.month', $this->month->format('Y-m'))
            ->where('images.data.1.item.code', 'P17')
            ->where('images.data.1.item.at', $local->format('d/m H:i'))
            ->has('names', 2)
            ->has('brands', 2)
            ->where('months', [$this->month->format('Y-m')])
            ->has('posts', 4));
});

test('the library page tells the upload how many images a post holds, from the server\'s limit', function () {
    $this->actingAs($this->user)
        ->get(route('app.content-plans.images.index'))
        ->assertInertia(fn ($page) => $page->where('maxPerPost', StoreContentPlanImages::MAX_PER_POST));
});

test('the empty library renders', function () {
    $this->actingAs($this->user)
        ->get(route('app.content-plans.images.index'))
        ->assertInertia(fn ($page) => $page->where('counts', ['total' => 0, 'waiting' => 0])->has('images.data', 0));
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

test('the upload to one post refuses a library name the library already has', function () {
    $name = libraryName('LX', 'P17', $this->month->addDays(2)->setTime(19, 0));
    libraryUpload($this, [UploadedFile::fake()->image($name)])->assertOk();

    $response = $this->actingAs($this->user)->post(
        route('app.content-plans.images.store', $this->lxPlan),
        ['files' => [UploadedFile::fake()->image($name)], 'item_id' => $this->lxP18->id],
        ['Accept' => 'application/json'],
    )->assertOk();

    expect($response->json('duplicates'))->toBe([$name])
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


/**
 * Creates one image row straight in the library, without the upload and its matcher.
 */
function libraryImage(array $attributes = []): ContentPlanImage
{
    static $counter = 0;
    $counter++;

    return ContentPlanImage::query()->create([
        'workspace_id' => test()->workspace->id, 'content_plan_id' => null, 'content_plan_item_id' => null, 'position' => $counter,
        'disk' => config('filesystems.default'), 'path' => "medias/content-plans/seed-{$counter}.png", 'original_name' => "seed-{$counter}.png",
        'mime_type' => 'image/png', 'size' => 1, ...$attributes,
    ]);
}

function libraryNames($response): array
{
    return collect($response->viewData('page')['props']['images']['data'])->pluck('name')->all();
}

test('the library page pages the images and keeps the groups together', function () {
    config(['app.pagination.default' => 3]);

    libraryImage(['original_name' => 'loose.png']);
    $nextMonth = $this->month->addMonthNoOverflow();
    $laterPlan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->lx->id, 'month' => $nextMonth->toDateString()]);

    foreach (['a.png' => [$this->lxPlan, 1], 'b.png' => [$this->lxPlan, 2], 'c.png' => [$laterPlan, 1], 'd.png' => [$this->fpPlan, 1]] as $name => [$plan, $position]) {
        libraryImage(['original_name' => $name, 'content_plan_id' => $plan->id, 'position' => $position]);
    }

    $first = $this->actingAs($this->user)->get(route('app.content-plans.images.index'))->assertOk();

    // no plan first, then brand name (First Post before Luxe Hotel), then the newest month first
    expect(libraryNames($first))->toBe(['loose.png', 'd.png', 'c.png']);

    $this->actingAs($this->user)->get(route('app.content-plans.images.index', ['page' => 2]))
        ->assertInertia(fn ($page) => $page->has('images.data', 2)->where('images.data.0.name', 'a.png')->where('images.data.1.name', 'b.png')->where('counts.total', 5));
});

test('the search matches every word of the name in any case, and a percent sign is not a wildcard', function () {
    libraryImage(['original_name' => 'Summer Sale_Banner.png']);
    libraryImage(['original_name' => 'Summer 50% off.png']);
    libraryImage(['original_name' => 'winter.png']);

    $names = fn (string $q): array => libraryNames($this->actingAs($this->user)->get(route('app.content-plans.images.index', ['q' => $q])));

    expect($names('SALE summer'))->toBe(['Summer Sale_Banner.png'])
        ->and($names('50%'))->toBe(['Summer 50% off.png'])
        ->and($names('%'))->toBe(['Summer 50% off.png'])
        ->and($names('sale_banner'))->toBe(['Summer Sale_Banner.png'])
        ->and($names('sale-banner'))->toBe([])
        ->and($names('nothing'))->toBe([]);
});

test('the brand, month and status filters narrow the images, and none means no plan', function () {
    $nextMonth = $this->month->addMonthNoOverflow();
    $laterPlan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->lx->id, 'month' => $nextMonth->toDateString()]);

    libraryImage(['original_name' => 'loose.png']);
    libraryImage(['original_name' => 'lx-attached.png', 'content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $this->lxP17->id]);
    libraryImage(['original_name' => 'lx-waiting.png', 'content_plan_id' => $this->lxPlan->id]);
    libraryImage(['original_name' => 'lx-later.png', 'content_plan_id' => $laterPlan->id]);
    libraryImage(['original_name' => 'fp.png', 'content_plan_id' => $this->fpPlan->id, 'content_plan_item_id' => $this->fpP01->id]);

    $names = fn (array $query): array => libraryNames($this->actingAs($this->user)->get(route('app.content-plans.images.index', $query)));
    $sorted = fn (array $list): array => collect($list)->sort()->values()->all();

    expect($sorted($names(['brand' => 'none'])))->toBe(['loose.png'])
        ->and($sorted($names(['brand' => $this->fp->id])))->toBe(['fp.png'])
        ->and($sorted($names(['brand' => $this->lx->id])))->toBe(['lx-attached.png', 'lx-later.png', 'lx-waiting.png'])
        ->and($sorted($names(['month' => $nextMonth->format('Y-m')])))->toBe(['lx-later.png'])
        ->and($sorted($names(['status' => 'waiting'])))->toBe(['loose.png', 'lx-later.png', 'lx-waiting.png'])
        ->and($sorted($names(['status' => 'attached'])))->toBe(['fp.png', 'lx-attached.png'])
        ->and($sorted($names(['brand' => $this->lx->id, 'month' => $this->month->format('Y-m'), 'status' => 'waiting'])))->toBe(['lx-waiting.png']);

    // the counts and the name list are the whole library, whatever the filters
    $this->actingAs($this->user)->get(route('app.content-plans.images.index', ['status' => 'waiting']))
        ->assertInertia(fn ($page) => $page->where('counts', ['total' => 5, 'waiting' => 3])->has('names', 5)->where('filters.status', 'waiting'));
});

test('a filter that is not valid is refused', function (array $query, string $field) {
    $this->actingAs($this->user)->get(route('app.content-plans.images.index', $query))->assertSessionHasErrors($field);
})->with([
    'status' => [['status' => 'all'], 'status'],
    'month' => [['month' => '2027-13'], 'month'],
    'brand' => [['brand' => 'not-a-brand'], 'brand'],
]);

test('the library of another workspace never shows in the list or the filters', function () {
    libraryImage(['original_name' => 'ours.png']);

    $stranger = User::factory()->create();
    $strangerWorkspace = Workspace::factory()->create(['user_id' => $stranger->id]);
    $stranger->update(['current_workspace_id' => $strangerWorkspace->id]);

    $this->actingAs($stranger)->get(route('app.content-plans.images.index', ['q' => 'ours']))
        ->assertInertia(fn ($page) => $page->has('images.data', 0)->has('names', 0)->has('brands', 0)->has('months', 0));
});

test('several images are attached to one post at once, in their order, up to what fits', function () {
    $first = libraryImage(['original_name' => 'one.png']);
    $second = libraryImage(['original_name' => 'two.png']);

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move-many'), ['ids' => [$second->id, $first->id], 'item_id' => $this->lxP18->id])
        ->assertRedirect()
        ->assertSessionHas('flash.success');

    expect($this->lxP18->images()->pluck('original_name')->all())->toBe(['one.png', 'two.png'])
        ->and($first->fresh()->content_plan_id)->toBe($this->lxPlan->id);
});

test('a bulk attach stops at the post cap and reports what it left', function () {
    for ($i = 0; $i < StoreContentPlanImages::MAX_PER_POST - 1; $i++) {
        libraryImage(['content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $this->lxP18->id]);
    }
    $a = libraryImage(['original_name' => 'a.png']);
    $b = libraryImage(['original_name' => 'b.png']);

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move-many'), ['ids' => [$a->id, $b->id], 'item_id' => $this->lxP18->id])
        ->assertSessionHas('flash.success', fn (string $message): bool => str_contains($message, 'P18'));

    expect($this->lxP18->images()->count())->toBe(StoreContentPlanImages::MAX_PER_POST)
        ->and($a->fresh()->content_plan_item_id)->toBe($this->lxP18->id)
        ->and($b->fresh()->content_plan_item_id)->toBeNull();
});

test('a bulk attach or detach leaves the images of a published post alone and refuses a published target', function () {
    $published = libraryPost($this->lxPlan, 'P41', $this->month->addDays(26)->setTime(8, 0), ItemStatus::Published);
    $locked = libraryImage(['content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $published->id]);
    $free = libraryImage(['content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $this->lxP17->id]);

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move-many'), ['ids' => [$locked->id, $free->id], 'item_id' => null])
        ->assertRedirect();

    expect($locked->fresh()->content_plan_item_id)->toBe($published->id)
        ->and($free->fresh()->content_plan_item_id)->toBeNull();

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move-many'), ['ids' => [$free->id], 'item_id' => $published->id])
        ->assertSessionHasErrors('images');

    expect($free->fresh()->content_plan_item_id)->toBeNull();
});

test('a bulk move touches only the current workspace', function () {
    $ours = libraryImage(['original_name' => 'ours.png']);

    $stranger = User::factory()->create();
    $strangerWorkspace = Workspace::factory()->create(['user_id' => $stranger->id]);
    $stranger->update(['current_workspace_id' => $strangerWorkspace->id]);

    // their images only: ours is ignored, and a post of ours is not theirs to fill
    $this->actingAs($stranger)->patch(route('app.content-plans.images.move-many'), ['ids' => [$ours->id], 'item_id' => null])->assertRedirect();
    $this->actingAs($stranger)->patch(route('app.content-plans.images.move-many'), ['ids' => [$ours->id], 'item_id' => $this->lxP18->id])->assertNotFound();

    $this->actingAs($this->user)->patch(route('app.content-plans.images.move-many'), ['ids' => []])->assertSessionHasErrors('ids');

    expect($ours->fresh()->content_plan_item_id)->toBeNull()->and($this->lxP18->images()->count())->toBe(0);
});

function fillPost(ContentPlanItem $post, ContentPlan $plan, int $count): void
{
    foreach (range(1, $count) as $position) {
        ContentPlanImage::query()->create([
            'workspace_id' => $plan->workspace_id, 'content_plan_id' => $plan->id, 'content_plan_item_id' => $post->id, 'position' => $position,
            'disk' => config('filesystems.default'), 'path' => "medias/content-plans/fill-{$post->id}-{$position}.png", 'original_name' => "fill-{$position}.png", 'mime_type' => 'image/png', 'size' => 1,
        ]);
    }
}

test('a folder upload keeps the same file name in the folder of each post', function () {
    $response = $this->actingAs($this->user)->post(
        route('app.content-plans.images.store', $this->lxPlan),
        ['files' => [UploadedFile::fake()->image('banner.png'), UploadedFile::fake()->image('banner.png'), UploadedFile::fake()->image('banner.png')], 'paths' => ['Tháng 12/P17/banner.png', 'Tháng 12/P18/banner.png', 'Tháng 12/P18/banner.png']],
        ['Accept' => 'application/json'],
    )->assertOk();

    expect($response->json('attached'))->toBe(['P17' => 1, 'P18' => 1])
        ->and($response->json('duplicates'))->toBe(['banner.png'])
        ->and($this->lxP17->images()->count())->toBe(1)
        ->and($this->lxP18->images()->count())->toBe(1);
});

test('a plain name collides only among the images waiting, while a library name stays unique everywhere', function () {
    libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();
    $again = libraryUpload($this, [UploadedFile::fake()->image('LOGO.png')])->assertOk();

    expect($again->json('duplicates'))->toBe(['LOGO.png']);

    $this->actingAs($this->user)->post(
        route('app.content-plans.images.store', $this->lxPlan),
        ['files' => [UploadedFile::fake()->image('logo.png')], 'item_id' => $this->lxP18->id],
        ['Accept' => 'application/json'],
    )->assertOk()->assertJsonPath('duplicates', []);

    expect(ContentPlanImage::query()->where('original_name', 'logo.png')->count())->toBe(2);
});

test('the duplicate check under the lock ignores case', function () {
    ContentPlanImage::query()->create([
        'workspace_id' => $this->workspace->id, 'content_plan_id' => $this->lxPlan->id, 'content_plan_item_id' => $this->lxP18->id, 'position' => 1,
        'disk' => config('filesystems.default'), 'path' => 'medias/content-plans/a.png', 'original_name' => 'Banner.PNG', 'mime_type' => 'image/png', 'size' => 1,
    ]);
    $exists = new ReflectionMethod(StoreContentPlanImages::class, 'nameExists');

    expect($exists->invoke(null, $this->workspace->id, 'banner.png', $this->lxP18))->toBeTrue()
        ->and($exists->invoke(null, $this->workspace->id, 'banner.png', $this->lxP17))->toBeFalse();
});

test('the cap of a post is counted when the image is placed, not only before', function () {
    fillPost($this->lxP18, $this->lxPlan, StoreContentPlanImages::MAX_PER_POST);
    $isFull = new ReflectionMethod(StoreContentPlanImages::class, 'isFull');
    libraryUpload($this, [UploadedFile::fake()->image('logo.png')])->assertOk();
    $image = ContentPlanImage::query()->where('original_name', 'logo.png')->sole();

    expect($isFull->invoke(null, $this->lxP18))->toBeTrue()
        ->and(StoreContentPlanImages::move($image, $this->lxP18))->toBeFalse()
        ->and($image->refresh()->content_plan_item_id)->toBeNull();
});

test('moving an image onto the post it already belongs to works when that post holds the most', function () {
    fillPost($this->lxP18, $this->lxPlan, StoreContentPlanImages::MAX_PER_POST);
    $image = $this->lxP18->images()->first();

    $this->actingAs($this->user)->patch(route('app.content-plans.images.move', $image), ['item_id' => $this->lxP18->id])
        ->assertSessionHasNoErrors();
});

test('deleting several images says how many were kept because their post is published', function () {
    $published = libraryPost($this->lxPlan, 'P41', $this->month->addDays(26)->setTime(8, 0), ItemStatus::Published);
    fillPost($published, $this->lxPlan, 2);

    $this->actingAs($this->user)
        ->delete(route('app.content-plans.images.destroy-many'), ['ids' => $published->images()->pluck('id')->all()])
        ->assertSessionHas('flash.success', trans('content_plans.library.bulk_delete_kept', ['count' => 2], 'vi'));

    expect($published->images()->count())->toBe(2);
});

test('a name never lands on a post that already went out or whose time has passed, so the current post is chosen', function () {
    $local = $this->month->addDays(15)->setTime(11, 0);
    $past = libraryPost($this->lxPlan, 'P50', $local->subYear());
    $sent = libraryPost($this->fpPlan, 'P50', $local, ItemStatus::Published);
    $current = libraryPost($this->lxPlan, 'P51', $local);

    libraryUpload($this, [UploadedFile::fake()->image(libraryName('LX', 'P99', $local))])->assertOk();

    expect($current->images()->count())->toBe(1)->and($past->images()->count() + $sent->images()->count())->toBe(0);
});

test('when the same day and hour repeat across years, the nearest upcoming post is chosen', function () {
    $local = $this->month->addDays(16)->setTime(14, 0);
    $nearest = libraryPost($this->lxPlan, 'P61', $local->addYear());
    $later = libraryPost($this->lxPlan, 'P62', $local->addYears(3));
    $taken = [$nearest->publish_at->setTimezone(LIBRARY_TZ)->dayOfWeekIso, $later->publish_at->setTimezone(LIBRARY_TZ)->dayOfWeekIso];
    $weekday = collect(range(1, 6))->first(fn (int $iso): bool => ! in_array($iso, $taken, true));
    $name = sprintf('LX-P99_T%d-%s_14h.png', $weekday + 1, $local->format('d-m'));

    libraryUpload($this, [UploadedFile::fake()->image($name)])->assertOk();

    expect($nearest->images()->count())->toBe(1)->and($later->images()->count())->toBe(0);
});
