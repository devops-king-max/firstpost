<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Ai\Agents\MonthlyContentPlanner;
use App\Ai\Agents\MonthlyTopicSuggester;
use App\Enums\ContentPlan\ItemStatus;
use App\Jobs\ContentPlan\GenerateContentPlanMonth;
use App\Mail\ContentPlanMonthReminder;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'name' => 'First Post',
        'pillars' => [
            ['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2'],
            ['code' => 'C3', 'name' => 'Mùa vụ', 'color' => '#E2EFDA'],
        ],
        'default_schedule' => [['day' => 2, 'time' => '20:00'], ['day' => 6, 'time' => '08:00']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $this->brand->id,
        'month' => '2027-03-01',
    ]);
});

function aiAnswer(): string
{
    return "Đây là kế hoạch:\n```json\n".json_encode(['weeks' => [
        ['theme' => 'Ngày 8/3', 'posts' => [
            ['date' => '2027-03-02', 'time' => '20:00', 'pillar' => 'C1', 'angle' => 'Rà soát quý 1', 'hook' => 'Quý 1 của bạn ra sao?', 'image_text' => 'RÀ SOÁT Q1', 'caption_points' => 'Ba câu hỏi', 'cta' => 'Inbox', 'why_now' => 'Giữa quý', 'notes' => ''],
            ['date' => '2027-03-06', 'time' => '08:00', 'pillar' => 'C9', 'angle' => '8/3', 'hook' => '8/3 nói gì với khách nữ?'],
        ]],
        ['theme' => 'Ngoài tháng', 'posts' => [
            ['date' => '2027-04-02', 'time' => '20:00', 'pillar' => 'C3', 'hook' => 'Bài sai tháng'],
            ['date' => '2027-03-09', 'hook' => '', 'angle' => ''],
        ]],
    ]], JSON_UNESCAPED_UNICODE)."\n```";
}

test('the free slots follow the weekly schedule and skip taken times', function () {
    $this->plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::Planned, 'publish_at' => '2027-03-02 13:00:00']);
    $start = CarbonImmutable::parse('2027-03-01', 'Asia/Ho_Chi_Minh');

    $slots = GenerateMonthlyIdeas::freeSlots($this->plan, $start, $start->endOfMonth());

    // March 2027: 5 Tuesdays + 4 Saturdays, minus the Tuesday 02/03 20:00 already planned
    expect($slots)->toHaveCount(8)
        ->and($slots->first()->format('d/m H:i'))->toBe('06/03 08:00');
});

test('AI ideas are added as drafts in new weeks, keeping only valid pillars and dates', function () {
    MonthlyContentPlanner::fake([aiAnswer()]);

    $added = GenerateMonthlyIdeas::execute($this->plan, 'Nhấn mạnh 8/3');

    $items = $this->plan->items()->get()->keyBy('hook');

    expect($added)->toBe(3)
        ->and($this->plan->weeks()->count())->toBe(2)
        ->and($items->pluck('status')->unique()->all())->toEqual([ItemStatus::AiDraft])
        ->and($items['Quý 1 của bạn ra sao?']->pillar)->toBe('C1')
        ->and($items['Quý 1 của bạn ra sao?']->publish_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'))->toBe('02/03/2027 20:00')
        ->and($items['8/3 nói gì với khách nữ?']->pillar)->toBeNull()
        ->and($items['Bài sai tháng']->publish_at)->toBeNull()
        ->and($this->plan->weeks()->first()->label)->toContain('NGÀY 8/3', 'Nháp AI');

    MonthlyContentPlanner::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Nhấn mạnh 8/3')
        && str_contains($prompt->agent->instructions(), 'T3 02/03/2027 20:00'));
});

test('an answer without the JSON plan is refused', function () {
    MonthlyContentPlanner::fake(['Xin lỗi, tôi không làm được.']);

    expect(fn () => GenerateMonthlyIdeas::execute($this->plan))->toThrow(RuntimeException::class);
    expect($this->plan->items()->count())->toBe(0);
});

test('the job records a failure on the plan', function () {
    MonthlyContentPlanner::fake(['không có JSON']);
    $this->plan->update(['ai_status' => ContentPlan::AI_GENERATING]);

    (new GenerateContentPlanMonth($this->plan))->handle();

    expect($this->plan->fresh()->ai_status)->toBe(ContentPlan::AI_FAILED)
        ->and($this->plan->fresh()->ai_error)->not->toBeEmpty();
});

test('the page starts a background run once and shows it as running', function () {
    Queue::fake();

    $this->actingAs($this->user)
        ->post(route('app.content-plans.generate', $this->plan), ['guidance' => 'Tập trung 8/3'])
        ->assertSessionHasNoErrors();

    Queue::assertPushed(GenerateContentPlanMonth::class, fn ($job) => $job->guidance === 'Tập trung 8/3');

    $this->actingAs($this->user)
        ->post(route('app.content-plans.generate', $this->plan))
        ->assertSessionHasErrors('guidance');

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page->where('plan.ai.generating', true));
});

test('a month without a plan can be created and planned by the AI in one step', function () {
    Queue::fake();

    $this->actingAs($this->user)
        ->post(route('app.content-plans.store'), ['brand_id' => $this->brand->id, 'month' => '2027-04', 'generate' => true])
        ->assertRedirect();

    Queue::assertPushed(GenerateContentPlanMonth::class);
    expect(ContentPlan::query()->whereDate('month', '2027-04-01')->value('ai_status'))->toBe(ContentPlan::AI_GENERATING);
});

test('AI drafts can be accepted or discarded together', function () {
    MonthlyContentPlanner::fake([aiAnswer(), aiAnswer()]);
    GenerateMonthlyIdeas::execute($this->plan);
    $this->plan->items()->create(['code' => 'P99', 'position' => 9, 'status' => ItemStatus::Approved]);

    $this->actingAs($this->user)->post(route('app.content-plans.drafts.accept', $this->plan))->assertSessionHasNoErrors();
    expect($this->plan->items()->where('status', ItemStatus::Planned)->count())->toBe(3);

    GenerateMonthlyIdeas::execute($this->plan);
    $this->actingAs($this->user)->delete(route('app.content-plans.drafts.discard', $this->plan))->assertRedirect();

    expect($this->plan->items()->count())->toBe(4)
        ->and($this->plan->weeks()->count())->toBe(2);
});

test('the monthly reminder emails the owner once when next month is not full', function () {
    Mail::fake();
    $this->travelTo(CarbonImmutable::parse('2027-02-01 08:00', 'Asia/Ho_Chi_Minh'));

    $this->artisan('content-plans:remind')->assertSuccessful();
    $this->artisan('content-plans:remind')->assertSuccessful();

    Mail::assertQueued(ContentPlanMonthReminder::class, 1);
    Mail::assertQueued(ContentPlanMonthReminder::class, fn ($mail) => $mail->hasTo($this->user->email)
        && $mail->month === '2027-03' && $mail->planned === 0 && $mail->slots === 9);
});

test('no reminder is sent when every slot of next month already has a post', function () {
    Mail::fake();
    $start = CarbonImmutable::parse('2027-03-01', 'Asia/Ho_Chi_Minh');

    foreach (GenerateMonthlyIdeas::freeSlots($this->plan, $start, $start->endOfMonth()) as $index => $slot) {
        $this->plan->items()->create(['code' => sprintf('P%02d', $index + 1), 'position' => $index, 'status' => ItemStatus::Planned, 'publish_at' => $slot->utc()]);
    }

    $this->artisan('content-plans:remind', ['--month' => '2027-03'])->assertSuccessful();

    Mail::assertNothingQueued();
});

test('the AI proposes topics for a month and nothing is saved', function () {
    MonthlyTopicSuggester::fake([json_encode(['topics' => [
        ['title' => 'Chuẩn bị Tết cho doanh nghiệp nhỏ', 'pillar' => 'C3', 'reason' => 'Tết gần'],
        ['title' => '', 'pillar' => 'C1'],
        ['title' => 'Rà soát quý 1', 'pillar' => 'C1', 'reason' => 'Giữa quý'],
    ]], JSON_UNESCAPED_UNICODE)]);

    $this->actingAs($this->user)
        ->postJson(route('app.content-plans.topics'), ['brand_id' => $this->brand->id, 'month' => '2027-03', 'guidance' => 'Có 1 bài tuyển dụng'])
        ->assertOk()
        ->assertJsonCount(2, 'topics')
        ->assertJsonPath('topics.0.title', 'Chuẩn bị Tết cho doanh nghiệp nhỏ');

    MonthlyTopicSuggester::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Có 1 bài tuyển dụng'));
    expect($this->plan->items()->count())->toBe(0);
});

test('an unusable topic answer is refused and another workspace cannot ask', function () {
    MonthlyTopicSuggester::fake(['không phải JSON']);

    $this->actingAs($this->user)
        ->postJson(route('app.content-plans.topics'), ['brand_id' => $this->brand->id, 'month' => '2027-03'])
        ->assertStatus(422)
        ->assertJsonPath('message', __('content_plans.ai.bad_answer'));

    $other = User::factory()->create();
    $otherWorkspace = Workspace::factory()->create(['user_id' => $other->id]);
    $other->update(['current_workspace_id' => $otherWorkspace->id]);

    $this->actingAs($other)
        ->postJson(route('app.content-plans.topics'), ['brand_id' => $this->brand->id, 'month' => '2027-03'])
        ->assertNotFound();
});

test('the chosen topics are added to the guidance of the month run', function () {
    Queue::fake();

    $this->actingAs($this->user)
        ->post(route('app.content-plans.generate', $this->plan), ['guidance' => 'Tránh nói về giá', 'topics' => ['Tết cho doanh nghiệp nhỏ', 'Rà soát quý 1']])
        ->assertSessionHasNoErrors();

    Queue::assertPushed(GenerateContentPlanMonth::class, fn ($job) => str_contains($job->guidance, '- Tết cho doanh nghiệp nhỏ')
        && str_contains($job->guidance, '- Rà soát quý 1')
        && str_contains($job->guidance, 'Tránh nói về giá'));
});

test('one publishing time holds one post: ideas can be proposed again for a slot until something is made for it', function () {
    MonthlyContentPlanner::fake([aiAnswer()]);
    $kept = $this->plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::Planned, 'publish_at' => '2027-03-02 13:00:00', 'hook' => 'Ý cũ']);

    GenerateMonthlyIdeas::execute($this->plan);

    $drafts = $this->plan->items()->where('status', ItemStatus::AiDraft)->whereNotNull('publish_at')->get();
    $sameTime = $drafts->first(fn ($draft) => $draft->publish_at->equalTo($kept->publish_at));
    expect($sameTime)->not->toBeNull()
        ->and($drafts->map(fn ($draft) => $draft->publish_at->format('Y-m-d H:i'))->duplicates())->toBeEmpty();

    // picking it takes the place (and the code) of the post there
    $this->actingAs($this->user)
        ->post(route('app.content-plans.drafts.accept', $this->plan), ['ids' => [$sameTime->id]])
        ->assertSessionHasNoErrors();

    expect($kept->fresh())->toBeNull()
        ->and($sameTime->fresh()->only(['status', 'code']))->toBe(['status' => ItemStatus::Planned, 'code' => 'P01']);

    // a post with its caption keeps its time
    $sameTime->update(['caption' => 'Đã viết']);
    $start = CarbonImmutable::parse('2027-03-01', 'Asia/Ho_Chi_Minh');
    $open = GenerateMonthlyIdeas::openSlots($this->plan, $start, $start->endOfMonth());

    expect($open->map->format('d/m H:i')->all())->not->toContain('02/03 20:00');

    foreach ($open as $i => $slot) {
        $this->plan->items()->create(['code' => "F{$i}", 'position' => 10 + $i, 'status' => ItemStatus::Approved, 'publish_at' => $slot->utc()]);
    }
    Queue::fake();

    $this->actingAs($this->user)->post(route('app.content-plans.generate', $this->plan))->assertSessionHasErrors('guidance');
    Queue::assertNothingPushed();
});

test('a rejected idea gets another title at the same time, and two posts cannot share a time by hand', function () {
    MonthlyContentPlanner::fake([aiAnswer()]);
    $item = $this->plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::AiDraft, 'publish_at' => '2027-03-02 13:00:00', 'hook' => 'Ý cũ']);
    $other = $this->plan->items()->create(['code' => 'P02', 'position' => 2, 'status' => ItemStatus::Planned, 'publish_at' => '2027-03-06 01:00:00']);

    $this->actingAs($this->user)->post(route('app.content-plans.items.replace-idea', $item))->assertSessionHasNoErrors();

    expect($item->fresh()->hook)->toBe('Quý 1 của bạn ra sao?')
        ->and($item->fresh()->publish_at->format('Y-m-d H:i'))->toBe('2027-03-02 13:00');

    $item->update(['status' => ItemStatus::Planned]);

    $this->actingAs($this->user)
        ->patch(route('app.content-plans.items.update', $other), ['field' => 'publish_at', 'value' => '2027-03-02T20:00'])
        ->assertSessionHasErrors('value');
});
