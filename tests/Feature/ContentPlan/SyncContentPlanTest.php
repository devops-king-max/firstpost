<?php

declare(strict_types=1);

use App\Actions\ContentPlan\SyncContentPlanSource;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Idea\GenerationStatus;
use App\Events\ContentPlan\ContentPlanIdeaImported;
use App\Jobs\ContentPlan\GenerateContentPlanIdea;
use App\Models\ContentPlanSource;
use App\Models\Idea;
use App\Models\SocialAccount;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

const CONTENT_PLAN_HEADER = ['ID', 'Ngày đăng', 'Trụ cột', 'Trạng thái', 'Angle', 'Tiêu đề / Hook', 'Gợi ý chữ trên ảnh', 'Ý chính caption', 'CTA', 'Vì sao đăng lúc này', 'Lưu ý / cần xác nhận', 'Link bài đăng'];

/**
 * The weekday prefix the sheet writes before a date: T2 is Monday, CN is Sunday.
 */
function contentPlanWeekday(CarbonImmutable $date): string
{
    if ($date->dayOfWeek === 0) {
        return 'CN';
    }

    $number = $date->dayOfWeek + 1;

    return "T{$number}";
}

/**
 * "T3 08/12 · 20h" for a local wall clock.
 */
function contentPlanPublishCell(CarbonImmutable $local): string
{
    $weekday = contentPlanWeekday($local);

    return "{$weekday} {$local->format('d/m')} · {$local->hour}h";
}

/**
 * A post row in the sheet's column order.
 *
 * @return list<string>
 */
function contentPlanRow(string $id, CarbonImmutable $local, string $hook, string $status = 'Kế hoạch'): array
{
    return [$id, contentPlanPublishCell($local), 'C1 · Chuyên môn', $status, "Angle {$id}", $hook, "Image {$id}", "Caption {$id}", "CTA {$id}", "Why {$id}", "Notes {$id}", ''];
}

/**
 * The CSV of a plan tab: a title (with the range when given), a legend, the header and the rows.
 *
 * @param  list<list<string>>  $rows
 */
function contentPlanCsv(array $rows, ?CarbonImmutable $rangeStart = null, ?CarbonImmutable $rangeEnd = null): string
{
    $title = 'First Post · SOCIAL CONTENT PLAN';

    if ($rangeStart !== null && $rangeEnd !== null) {
        $title .= " · {$rangeStart->format('d/m/Y')} – {$rangeEnd->format('d/m/Y')}";
    }

    $stream = fopen('php://temp', 'r+');
    fputcsv($stream, ['', '', $title, '', '', '', '', '', '', '', '', ''], escape: '');
    fputcsv($stream, ['', '', '', '', 'C1 · Chuyên môn', 'C2 · Năng lực', '', '', '', '', '', ''], escape: '');
    fputcsv($stream, CONTENT_PLAN_HEADER, escape: '');

    foreach ($rows as $row) {
        fputcsv($stream, $row, escape: '');
    }

    rewind($stream);
    $csv = stream_get_contents($stream);
    fclose($stream);

    return $csv;
}

/**
 * Changes what the stub registered in beforeEach serves for the tab, so the next sync
 * reads it (a second Http::fake would not: the first matching stub wins).
 */
function fakeContentPlanSheet(ContentPlanSource $source, string $csv, int $status = 200): void
{
    $test = test();
    $test->sheets = [...$test->sheets, $source->sheet_id => ['body' => $csv, 'status' => $status]];
}

beforeEach(function () {
    Event::fake([ContentPlanIdeaImported::class]);
    Queue::fake([GenerateContentPlanIdea::class]);

    $this->sheets = [];
    Http::fake([
        config('trypost.content_plan.google_sheets_url').'/spreadsheets/d/*' => function (Request $request) {
            $sheet = data_get($this->sheets, Str::betweenFirst($request->url(), '/spreadsheets/d/', '/gviz'));

            return Http::response(data_get($sheet, 'body', ''), data_get($sheet, 'status', 404));
        },
    ]);

    $this->account = SocialAccount::factory()->facebook()->create(['timezone' => 'Asia/Ho_Chi_Minh']);
    $this->source = ContentPlanSource::factory()->forAccount($this->account)->create();

    $this->rangeStart = CarbonImmutable::create(now()->year + 1, 12, 7, 0, 0, 0, 'Asia/Ho_Chi_Minh');
    $this->rangeEnd = $this->rangeStart->addMonths(2)->endOfMonth();
});

test('post rows become pending ideas, skipping week separators and rows not planned', function () {
    $first = $this->rangeStart->addDay()->setTime(20, 0);
    $second = $this->rangeStart->addDays(5)->setTime(8, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([
        ['', '', 'TUẦN 1 · 07–13/12 · RA MẮT', '', '', '', '', '', '', '', '', ''],
        contentPlanRow('P01', $first, 'First Post là ai?'),
        contentPlanRow('P02', $second, "Noel còn 2 tuần:\nlàm gì?"),
        ['', '', 'TUẦN 2 · 14–20/12 · NOEL', '', '', '', '', '', '', '', '', ''],
        contentPlanRow('P03', $second->addDay(), 'Ebook', 'Chờ ebook'),
    ], $this->rangeStart, $this->rangeEnd));

    $result = SyncContentPlanSource::execute($this->source);

    expect($result)->toMatchArray(['created' => 2, 'updated' => 0, 'locked' => 0])
        ->and($result['skipped'])->toBe([['row_key' => 'P03', 'reason' => 'status: Chờ ebook']]);

    $ideas = Idea::query()->where('content_plan_source_id', $this->source->id)->orderBy('source_row_key')->get();

    expect($ideas->pluck('source_row_key')->all())->toBe(['P01', 'P02'])
        ->and($ideas->first()->title)->toBe('First Post là ai?')
        ->and($ideas->first()->body)->toBeNull()
        ->and($ideas->first()->workspace_id)->toBe($this->account->workspace_id)
        ->and($ideas->first()->idea_stage_id)->toBe($this->account->workspace->ideaStages()->value('id'))
        ->and($ideas->first()->generation_status)->toBe(GenerationStatus::Pending)
        ->and($ideas->first()->source_brief)->toMatchArray([
            'pillar' => 'C1 · Chuyên môn',
            'angle' => 'Angle P01',
            'hook' => 'First Post là ai?',
            'image_text' => 'Image P01',
            'caption_points' => 'Caption P01',
            'cta' => 'CTA P01',
            'why_now' => 'Why P01',
            'notes' => 'Notes P01',
        ])
        ->and($ideas->last()->title)->toBe("Noel còn 2 tuần:\nlàm gì?");

    Event::assertDispatchedTimes(ContentPlanIdeaImported::class, 2);

    expect($this->source->fresh()->last_synced_at)->not->toBeNull()
        ->and($this->source->fresh()->last_error)->toBeNull();
});

test('the header row is found by its column names wherever it sits', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);
    $plan = contentPlanCsv([contentPlanRow('P01', $publish, 'Hook')], $this->rangeStart, $this->rangeEnd);
    $csv = "\"note above the plan\"\n\"\"\n{$plan}";

    fakeContentPlanSheet($this->source, $csv);

    expect(SyncContentPlanSource::execute($this->source)['created'])->toBe(1);
});

test('a sheet without the header row records the error and imports nothing', function () {
    fakeContentPlanSheet($this->source, "\"<html>Sign in</html>\"\n");

    expect(fn () => SyncContentPlanSource::execute($this->source))->toThrow(RuntimeException::class);

    expect(Idea::query()->where('content_plan_source_id', $this->source->id)->exists())->toBeFalse()
        ->and($this->source->fresh()->last_error)->toContain('No header row')
        ->and($this->source->fresh()->last_synced_at)->toBeNull();
});

test('a refused fetch records the error', function () {
    fakeContentPlanSheet($this->source, '', 401);

    expect(fn () => SyncContentPlanSource::execute($this->source))->toThrow(RuntimeException::class);

    expect($this->source->fresh()->last_error)->toContain('HTTP 401');
});

test('a month before the range start rolls into the next year', function () {
    $december = $this->rangeStart->addDay()->setTime(20, 0);
    $january = CarbonImmutable::create($this->rangeStart->year + 1, 1, 15, 8, 0, 0, 'Asia/Ho_Chi_Minh');

    fakeContentPlanSheet($this->source, contentPlanCsv([
        contentPlanRow('P01', $december, 'December'),
        contentPlanRow('P02', $january, 'January'),
    ], $this->rangeStart, $this->rangeEnd));

    SyncContentPlanSource::execute($this->source);

    $publishAt = Idea::query()->where('content_plan_source_id', $this->source->id)->pluck('planned_publish_at', 'source_row_key');

    expect($publishAt['P01']->equalTo($december))->toBeTrue()
        ->and($publishAt['P02']->equalTo($january))->toBeTrue()
        ->and($publishAt['P02']->year)->toBe($this->rangeStart->year + 1);
});

test('the wall clock is read in the channel zone and stored in UTC', function () {
    $local = $this->rangeStart->addDay()->setTime(20, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $local, 'Hook')], $this->rangeStart, $this->rangeEnd));

    SyncContentPlanSource::execute($this->source);

    $idea = Idea::query()->where('content_plan_source_id', $this->source->id)->sole();

    expect($idea->planned_publish_at->utc()->format('Y-m-d H:i'))->toBe($local->utc()->format('Y-m-d H:i'))
        ->and($idea->planned_publish_at->utc()->hour)->toBe(13);
});

test('without a range in the title a date resolves to its next occurrence', function () {
    $zone = 'Asia/Ho_Chi_Minh';
    $passed = CarbonImmutable::now($zone)->subMonthNoOverflow()->startOfMonth()->addDays(14)->setTime(20, 0);
    $coming = CarbonImmutable::now($zone)->addMonthNoOverflow()->startOfMonth()->addDays(14)->setTime(8, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([
        contentPlanRow('P01', $passed, 'Passed'),
        contentPlanRow('P02', $coming, 'Coming'),
    ]));

    SyncContentPlanSource::execute($this->source);

    $publishAt = Idea::query()->where('content_plan_source_id', $this->source->id)->pluck('planned_publish_at', 'source_row_key');

    expect($publishAt['P01']->equalTo($passed->addYear()))->toBeTrue()
        ->and($publishAt['P02']->equalTo($coming))->toBeTrue();
});

test('syncing again never duplicates and refreshes a pending idea from the sheet', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);
    $rows = [contentPlanRow('P01', $publish, 'Hook one'), contentPlanRow('P02', $publish->addDays(4), 'Hook two')];

    fakeContentPlanSheet($this->source, contentPlanCsv($rows, $this->rangeStart, $this->rangeEnd));
    SyncContentPlanSource::execute($this->source);

    $again = SyncContentPlanSource::execute($this->source);

    expect($again)->toMatchArray(['created' => 0, 'updated' => 0, 'unchanged' => 2]);

    $moved = $publish->addDay()->setTime(19, 0);
    $rows[0] = contentPlanRow('P01', $moved, 'Hook one, rewritten');

    fakeContentPlanSheet($this->source, contentPlanCsv($rows, $this->rangeStart, $this->rangeEnd));
    $changed = SyncContentPlanSource::execute($this->source);

    $idea = Idea::query()->where('content_plan_source_id', $this->source->id)->where('source_row_key', 'P01')->sole();

    expect($changed)->toMatchArray(['created' => 0, 'updated' => 1, 'unchanged' => 1])
        ->and(Idea::query()->where('content_plan_source_id', $this->source->id)->count())->toBe(2)
        ->and($idea->planned_publish_at->equalTo($moved))->toBeTrue()
        ->and($idea->title)->toBe('Hook one, rewritten')
        ->and(data_get($idea->source_brief, 'hook'))->toBe('Hook one, rewritten');

    Event::assertDispatchedTimes(ContentPlanIdeaImported::class, 2);
});

test('a title a person edited is kept while the plan refreshes the brief and time', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish, 'Original hook')], $this->rangeStart, $this->rangeEnd));
    SyncContentPlanSource::execute($this->source);

    $idea = Idea::query()->where('content_plan_source_id', $this->source->id)->sole();
    $idea->update(['title' => 'My own title']);

    $moved = $publish->addDay();
    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $moved, 'New hook')], $this->rangeStart, $this->rangeEnd));
    SyncContentPlanSource::execute($this->source);

    $idea->refresh();

    expect($idea->title)->toBe('My own title')
        ->and($idea->planned_publish_at->equalTo($moved))->toBeTrue()
        ->and(data_get($idea->source_brief, 'hook'))->toBe('New hook');
});

test('an idea past pending generation or in approval is left alone', function (array $state) {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish, 'Original hook')], $this->rangeStart, $this->rangeEnd));
    SyncContentPlanSource::execute($this->source);

    $idea = Idea::query()->where('content_plan_source_id', $this->source->id)->sole();
    $idea->update($state);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish->addDay(), 'New hook')], $this->rangeStart, $this->rangeEnd));
    $result = SyncContentPlanSource::execute($this->source);

    $idea->refresh();

    expect($result)->toMatchArray(['locked' => 1, 'updated' => 0])
        ->and($idea->title)->toBe('Original hook')
        ->and($idea->planned_publish_at->equalTo($publish))->toBeTrue()
        ->and(data_get($idea->source_brief, 'hook'))->toBe('Original hook');
})->with([
    'generated' => [['generation_status' => GenerationStatus::Generated]],
    'in approval' => [['approval_status' => ApprovalStatus::Pending]],
]);

test('the sync command imports every source and reports a failing one', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);
    $broken = ContentPlanSource::factory()->forAccount($this->account)->create(['name' => 'Broken plan']);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish, 'Hook')], $this->rangeStart, $this->rangeEnd));
    fakeContentPlanSheet($broken, '', 404);

    $this->artisan('content-plan:sync')
        ->expectsOutputToContain("{$this->source->name}: 1 created")
        ->expectsOutputToContain('Broken plan: Google Sheets answered HTTP 404')
        ->assertFailed();

    expect(Idea::query()->where('content_plan_source_id', $this->source->id)->count())->toBe(1);
});

test('the sync command dry run parses without writing', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish, 'Hook')], $this->rangeStart, $this->rangeEnd));

    $this->artisan('content-plan:sync', ['--source' => $this->source->id, '--dry-run' => true])
        ->expectsOutputToContain('1 to import, 0 skipped')
        ->expectsOutputToContain("P01: {$publish->utc()->toIso8601String()}")
        ->assertSuccessful();

    expect(Idea::query()->where('content_plan_source_id', $this->source->id)->exists())->toBeFalse()
        ->and($this->source->fresh()->last_synced_at)->toBeNull();
});

test('the sync command also queues pending ideas whose generation never ran', function () {
    $publish = $this->rangeStart->addDay()->setTime(20, 0);
    $stuck = Idea::factory()->create(['workspace_id' => $this->account->workspace_id, 'content_plan_source_id' => $this->source->id, 'source_row_key' => 'P09', 'generation_status' => GenerationStatus::Pending]);
    Idea::factory()->create(['workspace_id' => $this->account->workspace_id, 'content_plan_source_id' => $this->source->id, 'source_row_key' => 'P10', 'generation_status' => GenerationStatus::Generated]);

    fakeContentPlanSheet($this->source, contentPlanCsv([contentPlanRow('P01', $publish, 'Hook')], $this->rangeStart, $this->rangeEnd));

    $this->artisan('content-plan:sync')->assertSuccessful();

    Queue::assertPushed(GenerateContentPlanIdea::class, fn (GenerateContentPlanIdea $job): bool => $job->idea->is($stuck));
    Queue::assertPushed(GenerateContentPlanIdea::class, fn (GenerateContentPlanIdea $job): bool => $job->idea->source_row_key === 'P01');
    Queue::assertPushed(GenerateContentPlanIdea::class, 2);
});
