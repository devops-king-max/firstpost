<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Caption\SaveContentPlanCaption;
use App\Actions\ContentPlan\Module\Image\MatchImageToPost;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake(config('filesystems.default'));

    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'name' => 'First Post',
        'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $this->brand->id,
        'month' => '2027-03-01',
    ]);

    $make = fn (string $code, ItemStatus $status) => $this->plan->items()->create([
        'code' => $code, 'position' => (int) substr($code, 1), 'status' => $status,
        'publish_at' => '2027-03-02 13:00:00', 'pillar' => 'C1', 'hook' => "Tiêu đề {$code}",
    ]);
    $this->p1 = $make('P01', ItemStatus::Approved);
    $this->p2 = $make('P02', ItemStatus::Approved);
    $this->p3 = $make('P03', ItemStatus::Published);
    SaveContentPlanCaption::execute($this->p1, 'Caption P01', null, 'manual');
});

function uploadPlanImages($test, array $files, array $paths = [], ?string $itemId = null)
{
    return $test->actingAs($test->user)->post(route('app.content-plans.images.store', $test->plan), array_filter([
        'files' => $files,
        'paths' => $paths,
        'item_id' => $itemId,
    ]), ['Accept' => 'application/json']);
}

test('folder and file names find their post, whatever the zero padding or the words after the code', function () {
    $items = $this->plan->items()->get();
    $code = fn (string $path) => MatchImageToPost::find($path, $items)?->code;

    expect($code('Tháng 3/P01/banner.png'))->toBe('P01')
        ->and($code('Thang 3/p2 - Noel/1.jpg'))->toBe('P02')
        ->and($code('Tháng 3/P01/P02/x.jpg'))->toBe('P02')
        ->and($code('Tháng 3/P02_cover.jpg'))->toBe('P02')
        ->and($code('Tháng 3/P1/P99/x.jpg'))->toBe('P01')
        ->and($code('Tháng 3/Khác/anh.jpg'))->toBeNull()
        ->and($code('P10/x.jpg'))->toBeNull();
});

test('a folder upload attaches each image to its post and keeps the others for attaching by hand', function () {
    uploadPlanImages($this, [
        UploadedFile::fake()->image('1.png', 1080, 1350),
        UploadedFile::fake()->image('2.jpg'),
        UploadedFile::fake()->image('P02_a.jpg'),
        UploadedFile::fake()->image('logo.png'),
    ], ['T3/P01/1.png', 'T3/P01/2.jpg', 'T3/P02_a.jpg', 'T3/Khác/logo.png'])
        ->assertOk()
        ->assertExactJson(['attached' => ['P01' => 2, 'P02' => 1], 'loose' => ['T3/Khác/logo.png'], 'full' => []]);

    $images = $this->p1->images()->get();

    expect($images->pluck('original_name')->all())->toBe(['1.png', '2.jpg'])
        ->and($images->first()->only(['position', 'width', 'height', 'relative_path']))
        ->toBe(['position' => 1, 'width' => 1080, 'height' => 1350, 'relative_path' => 'T3/P01/1.png'])
        ->and($this->p1->fresh()->status)->toBe(ItemStatus::HasMedia)
        // an image without a caption does not make the post ready
        ->and($this->p2->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($this->plan->looseImages()->sole()->original_name)->toBe('logo.png');

    expect($images->first()->path)->toStartWith('medias/content-plans/');
    Storage::disk(config('filesystems.default'))->assertExists($images->first()->path);
});

test('a published post gets no new images: its files wait to be attached instead', function () {
    uploadPlanImages($this, [UploadedFile::fake()->image('x.jpg')], ['T3/P03/x.jpg'])
        ->assertOk()
        ->assertJsonPath('loose', ['T3/P03/x.jpg']);

    uploadPlanImages($this, [UploadedFile::fake()->image('x.jpg')], [], $this->p3->id)->assertUnprocessable();

    expect($this->p3->images()->count())->toBe(0);
});

test('only images up to 10 MB are taken', function () {
    uploadPlanImages($this, [UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')], [], $this->p1->id)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('files.0');
    uploadPlanImages($this, [UploadedFile::fake()->image('big.jpg')->size(11000)], [], $this->p1->id)
        ->assertUnprocessable();

    expect(ContentPlanImage::query()->count())->toBe(0);
});

test('images are reordered, moved between posts and removed, and the status follows', function () {
    uploadPlanImages($this, [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')], [], $this->p1->id)->assertOk();
    [$a, $b] = $this->p1->images()->get()->all();

    $this->actingAs($this->user)
        ->put(route('app.content-plans.items.images.order', $this->p1), ['ids' => [$b->id, $a->id]])
        ->assertSessionHasNoErrors();
    expect($this->p1->images()->pluck('original_name')->all())->toBe(['b.jpg', 'a.jpg']);

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move', $b), ['item_id' => $this->p2->id])
        ->assertSessionHasNoErrors();
    expect($this->p2->images()->sole()->id)->toBe($b->id)
        ->and($this->p1->fresh()->status)->toBe(ItemStatus::HasMedia);

    $this->actingAs($this->user)->delete(route('app.content-plans.images.destroy', $a))->assertSessionHasNoErrors();

    expect($this->p1->fresh()->status)->toBe(ItemStatus::Written)
        ->and(ContentPlanImage::query()->whereKey($a->id)->exists())->toBeFalse();
    Storage::disk(config('filesystems.default'))->assertMissing($a->path);
});

test('a loose image is attached by hand, and a caption written later makes the post ready', function () {
    uploadPlanImages($this, [UploadedFile::fake()->image('anh.jpg')], ['T3/anh.jpg'])->assertOk();
    $image = $this->plan->looseImages()->sole();

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.images.move', $image), ['item_id' => $this->p2->id])
        ->assertSessionHasNoErrors();
    expect($this->p2->fresh()->status)->toBe(ItemStatus::Approved);

    SaveContentPlanCaption::execute($this->p2->fresh(), 'Caption P02', null, 'manual');

    expect($this->p2->fresh()->status)->toBe(ItemStatus::HasMedia);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page
            ->where('plan.loose_images', [])
            ->where('plan.progress.with_images', 1)
            ->where('plan.groups.0.items.1.images.0.name', 'anh.jpg')
            ->where('plan.groups.0.items.2.can_attach', false));
});

test('another workspace cannot see or change the images', function () {
    uploadPlanImages($this, [UploadedFile::fake()->image('a.jpg')], [], $this->p1->id)->assertOk();
    $image = $this->p1->images()->sole();

    $stranger = User::factory()->create();
    $stranger->update(['current_workspace_id' => Workspace::factory()->create(['user_id' => $stranger->id])->id]);

    $this->actingAs($stranger)
        ->post(route('app.content-plans.images.store', $this->plan), ['files' => [UploadedFile::fake()->image('b.jpg')]], ['Accept' => 'application/json'])
        ->assertNotFound();
    $this->actingAs($stranger)->delete(route('app.content-plans.images.destroy', $image))->assertNotFound();

    expect($this->p1->images()->count())->toBe(1);
});

test('deleting a post deletes its image files', function () {
    uploadPlanImages($this, [UploadedFile::fake()->image('a.jpg')], [], $this->p1->id)->assertOk();
    $path = $this->p1->images()->sole()->path;

    $this->actingAs($this->user)->delete(route('app.content-plans.items.destroy', $this->p1))->assertSessionHasNoErrors();

    Storage::disk(config('filesystems.default'))->assertMissing($path);
    expect(ContentPlanImage::query()->count())->toBe(0);
});

test('the page lists the same month plan of the other brands so a folder naming one reaches it', function () {
    $luxe = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'Luxe Hotel', 'pillars' => []]);
    $luxePlan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $luxe->id,
        'month' => '2027-03-01',
    ]);
    $luxePlan->items()->create([
        'code' => 'P04', 'position' => 4, 'status' => ItemStatus::Approved,
        'publish_at' => '2027-03-04 13:00:00', 'pillar' => 'C1', 'hook' => 'Luxe P04',
    ]);
    ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $luxe->id,
        'month' => '2027-04-01',
    ]);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page
            ->has('otherBrandPlans', 1)
            ->where('otherBrandPlans.0.id', $luxePlan->id)
            ->where('otherBrandPlans.0.brand', 'Luxe Hotel')
            ->where('otherBrandPlans.0.items.0.code', 'P04')
            ->where('otherBrandPlans.0.items.0.can_attach', true));
});
