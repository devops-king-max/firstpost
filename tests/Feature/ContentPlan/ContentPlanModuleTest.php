<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\ExportContentPlan;
use App\Actions\ContentPlan\Module\ImportContentPlan;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'First Post']);
    $this->csv = (string) file_get_contents(base_path('tests/fixtures/content-plans/first-post.csv'));
});

function decemberPlan(BrandProfile $brand): ContentPlan
{
    return ContentPlan::query()->where('brand_profile_id', $brand->id)->whereDate('month', '2026-12-01')->sole();
}

test('importing a sheet builds monthly plans with weeks, pillars and posts', function () {
    $result = ImportContentPlan::execute($this->brand, $this->csv);

    expect($result['created'])->toBeGreaterThan(0)
        ->and($result['updated'])->toBe(0)
        ->and($result['months'])->toContain('2026-12-01');

    $plan = decemberPlan($this->brand);
    $first = $plan->items()->where('code', 'P01')->sole();

    expect($plan->weeks()->count())->toBeGreaterThan(0)
        ->and($first->content_plan_week_id)->toBe($plan->weeks()->first()->id)
        ->and($first->pillar)->toBe('C2')
        ->and($first->status)->toBe(ItemStatus::Planned)
        ->and($first->hook)->toBe('First Post là ai và đồng hành cùng bạn ở đâu?')
        ->and($first->publish_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'))->toBe('08/12/2026 20:00')
        ->and(collect($this->brand->fresh()->pillars)->pluck('code')->all())->toContain('C1', 'C5');
});

test('importing again updates sheet columns and keeps the boss decision and caption', function () {
    ImportContentPlan::execute($this->brand, $this->csv);
    $item = decemberPlan($this->brand)->items()->where('code', 'P01')->sole();
    $item->update(['boss_approved' => true, 'boss_feedback' => 'Ổn', 'caption' => 'Caption đã viết', 'angle' => 'Sửa tay']);

    $result = ImportContentPlan::execute($this->brand, $this->csv);
    $item->refresh();

    expect($result['created'])->toBe(0)
        ->and($result['updated'])->toBeGreaterThan(0)
        ->and($item->angle)->toBe('Giới thiệu First Post')
        ->and($item->boss_approved)->toBeTrue()
        ->and($item->boss_feedback)->toBe('Ổn')
        ->and($item->caption)->toBe('Caption đã viết');
});

test('a file without the header row is refused', function () {
    $this->actingAs($this->user)
        ->post(route('app.content-plans.import'), [
            'brand_id' => $this->brand->id,
            'source' => 'csv',
            'file' => UploadedFile::fake()->createWithContent('plan.csv', "a,b,c\n1,2,3\n"),
        ])
        ->assertSessionHasErrors('file');

    expect(ContentPlan::query()->exists())->toBeFalse();
});

test('a CSV upload imports and opens the first month', function () {
    $this->actingAs($this->user)
        ->post(route('app.content-plans.import'), [
            'brand_id' => $this->brand->id,
            'source' => 'csv',
            'file' => UploadedFile::fake()->createWithContent('plan.csv', $this->csv),
        ])
        ->assertRedirect(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2026-12']));

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2026-12']))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('content-plans/Index')
            ->where('plan.groups.0.items.0.code', 'P01')
            ->where('plan.groups.0.items.0.publish_cell', 'T3 08/12 · 20h'));
});

test('a post field can be edited, with checks on status, date and ID', function () {
    ImportContentPlan::execute($this->brand, $this->csv);
    $item = decemberPlan($this->brand)->items()->where('code', 'P01')->sole();
    $patch = fn (string $field, mixed $value) => $this->actingAs($this->user)
        ->patch(route('app.content-plans.items.update', $item), ['field' => $field, 'value' => $value]);

    $patch('notes', 'Cần xác nhận giá')->assertSessionHasNoErrors();
    $before = $item->fresh()->status;
    // "approved" comes only from the boss review
    $patch('status', 'approved')->assertSessionHasErrors('value');
    $patch('publish_at', '2026-12-09T19:00')->assertSessionHasNoErrors();
    $patch('status', 'nonsense')->assertSessionHasErrors('value');
    $patch('code', 'P02')->assertSessionHasErrors('value');
    $patch('caption', 'không được sửa ở đây')->assertSessionHasErrors('field');

    $item->refresh();

    expect($item->notes)->toBe('Cần xác nhận giá')
        ->and($item->status)->toBe($before)
        ->and($item->publish_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m H:i'))->toBe('09/12 19:00')
        ->and($item->code)->toBe('P01');
});

test('rows and weeks can be added, reordered and deleted', function () {
    ImportContentPlan::execute($this->brand, $this->csv);
    $plan = decemberPlan($this->brand);
    $weeks = $plan->weeks()->get();

    $this->actingAs($this->user)
        ->post(route('app.content-plans.items.store', $plan), ['week_id' => $weeks[0]->id])
        ->assertSessionHasNoErrors();
    $added = $plan->items()->latest('created_at')->first();
    expect($added->content_plan_week_id)->toBe($weeks[0]->id);

    // move the new post under the second week
    $rows = [];
    foreach ($weeks as $week) {
        $rows[] = ['type' => 'week', 'id' => $week->id];
        foreach ($plan->items()->where('content_plan_week_id', $week->id)->whereKeyNot($added->id)->get() as $item) {
            $rows[] = ['type' => 'item', 'id' => $item->id];
        }
        if ($week->is($weeks[1])) {
            $rows[] = ['type' => 'item', 'id' => $added->id];
        }
    }
    $rows = array_merge($rows, $plan->items()->whereNull('content_plan_week_id')->get()->map(fn ($item) => ['type' => 'item', 'id' => $item->id])->all());

    $this->actingAs($this->user)->put(route('app.content-plans.order', $plan), ['rows' => $rows])->assertSessionHasNoErrors();
    expect($added->fresh()->content_plan_week_id)->toBe($weeks[1]->id);

    // a list missing a row is stale and is refused
    $this->actingAs($this->user)->put(route('app.content-plans.order', $plan), ['rows' => array_slice($rows, 1)])->assertSessionHasErrors();

    $this->actingAs($this->user)->delete(route('app.content-plans.items.destroy', $added))->assertSessionHasNoErrors();
    $this->actingAs($this->user)->delete(route('app.content-plans.weeks.destroy', $weeks[0]))->assertSessionHasNoErrors();

    expect(ContentPlanItem::query()->whereKey($added->id)->exists())->toBeFalse()
        ->and($plan->items()->where('code', 'P01')->value('content_plan_week_id'))->toBeNull();
});

test('a plan exports to CSV and Excel with the sheet columns', function () {
    ImportContentPlan::execute($this->brand, $this->csv);
    $plan = decemberPlan($this->brand);

    $csv = $this->actingAs($this->user)->get(route('app.content-plans.export', [$plan, 'csv']))->assertOk();
    expect($csv->headers->get('Content-Disposition'))->toContain('first-post-2026-12.csv')
        ->and($csv->getContent())->toContain('Tiêu đề / Hook', 'P01', 'T3 08/12 · 20h', 'TUẦN 1');

    $xlsx = $this->actingAs($this->user)->get(route('app.content-plans.export', [$plan, 'xlsx']))->assertOk();
    expect(substr((string) $xlsx->getContent(), 0, 2))->toBe('PK');

    // a re-import of the export gives back the same posts
    $other = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'Copy']);
    $result = ImportContentPlan::execute($other, ExportContentPlan::csv($plan));
    expect($result['created'])->toBe($plan->items()->count());
});

test('another workspace cannot read or change a plan', function () {
    ImportContentPlan::execute($this->brand, $this->csv);
    $plan = decemberPlan($this->brand);
    $item = $plan->items()->first();
    $stranger = User::factory()->create();
    $stranger->update(['current_workspace_id' => Workspace::factory()->create(['user_id' => $stranger->id])->id]);

    $this->actingAs($stranger)->get(route('app.content-plans.export', [$plan, 'csv']))->assertNotFound();
    $this->actingAs($stranger)->patch(route('app.content-plans.items.update', $item), ['field' => 'notes', 'value' => 'x'])->assertNotFound();
    $this->actingAs($stranger)->put(route('app.content-plans.brands.update', $this->brand), ['name' => 'x', 'timezone' => 'UTC'])->assertNotFound();
});

test('the brand profile saves pillars, schedule and a sheet link', function () {
    $this->actingAs($this->user)
        ->put(route('app.content-plans.brands.update', $this->brand), [
            'name' => 'First Post',
            'tone' => 'Thân thiện, chuyên nghiệp',
            'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2', 'share' => 30]],
            'default_schedule' => [['day' => 2, 'time' => '20:00'], ['day' => 6, 'time' => '08:00']],
            'approver_email' => 'boss@example.com',
            'sheet_url' => 'https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit#gid=1559621354',
            'timezone' => 'Asia/Ho_Chi_Minh',
        ])
        ->assertSessionHasNoErrors();

    $brand = $this->brand->fresh();
    expect($brand->pillars[0]['code'])->toBe('C1')
        ->and($brand->default_schedule)->toHaveCount(2)
        ->and($brand->approver_email)->toBe('boss@example.com');

    $this->actingAs($this->user)
        ->put(route('app.content-plans.brands.update', $this->brand), [
            'name' => 'First Post',
            'pillars' => [['code' => 'C1', 'name' => 'x', 'color' => 'red']],
            'timezone' => 'Asia/Ho_Chi_Minh',
        ])
        ->assertSessionHasErrors('pillars.0.color');

    $this->actingAs($this->user)
        ->put(route('app.content-plans.brands.update', $this->brand), [
            'name' => 'First Post',
            'sheet_url' => 'https://docs.google.com/document/d/abc/edit',
            'timezone' => 'Asia/Ho_Chi_Minh',
        ])
        ->assertSessionHasErrors('sheet_url');
});
