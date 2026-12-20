<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Module\AcceptContentPlanDrafts;
use App\Actions\ContentPlan\Module\Caption\SaveContentPlanCaption;
use App\Actions\ContentPlan\Module\Caption\WriteContentPlanCaption;
use App\Actions\ContentPlan\Module\ContentPlanOrder;
use App\Actions\ContentPlan\Module\ExportContentPlan;
use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Actions\ContentPlan\Module\ImportContentPlan;
use App\Actions\ContentPlan\Module\Publish\PublishContentPlanItem;
use App\Actions\ContentPlan\Module\Publish\ScheduleContentPlanItem;
use App\Actions\ContentPlan\Module\ReplaceContentPlanIdea;
use App\Actions\ContentPlan\Module\Review\ReviseContentPlanItem;
use App\Actions\ContentPlan\Module\Review\SendContentPlanReview;
use App\Actions\ContentPlan\Module\SuggestMonthlyTopics;
use App\Enums\ContentPlan\ItemStatus;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Http\Controllers\Controller;
use App\Jobs\ContentPlan\GenerateContentPlanMonth;
use App\Jobs\ContentPlan\WriteContentPlanCaptions;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanCaption;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\ContentPlanWeek;
use App\Models\Workspace;
use App\Support\ContentPlan\GoogleSheetUrl;
use App\Support\ContentPlan\PlanDates;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/**
 * "Ý tưởng content": a brand's monthly plan laid out like the planning sheet, edited cell by cell.
 */
class ContentPlanController extends Controller
{
    private const int GENERATION_MINUTES = 15;

    private const int WRITING_MINUTES = 30;

    /** Facebook takes photos up to 10 MB. */
    private const int IMAGE_MAX_KB = 10240;

    public function index(Request $request): Response
    {
        $workspace = $this->workspace($request);
        $brands = BrandProfile::query()->where('workspace_id', $workspace->id)->orderBy('name')->get();
        $brand = $brands->firstWhere('id', $request->query('brand')) ?? $brands->first();

        $months = $brand?->contentPlans()->orderBy('month')->pluck('month')->map(fn ($month): string => $month->format('Y-m'))->values() ?? collect();
        $month = $this->month($request->query('month'), $months->all(), $brand);
        $plan = $brand?->contentPlans()->whereDate('month', $month.'-01')->with(['weeks', 'items.captions', 'items.images', 'looseImages', 'brand.socialAccount'])->first();

        return Inertia::render('content-plans/Index', [
            'brands' => $brands->map(fn (BrandProfile $item): array => ['id' => $item->id, 'name' => $item->name])->values(),
            'brand' => $brand === null ? null : [
                'id' => $brand->id,
                'name' => $brand->name,
                'pillars' => $brand->pillars ?? [],
                'has_sheet' => filled($brand->sheet_url),
                'timezone' => $brand->tz(),
            ],
            'months' => $months,
            'month' => $month,
            'plan' => $plan === null ? null : $this->planProps($plan),
            'otherBrandPlans' => $this->otherBrandPlans($workspace->id, $brand, $month),
            'aiModel' => $this->aiModelLabel(),
            'statuses' => collect(ItemStatus::cases())->map(fn (ItemStatus $status): array => ['value' => $status->value, 'label' => $status->label()])->values(),
        ]);
    }

    /**
     * The same month's plan of every other brand, so a folder dropped on one brand's page can name another brand
     * and have its images go there.
     *
     * @return list<array{id: string, brand: string, items: list<array{code: string, hook: string|null, can_attach: bool}>}>
     */
    private function otherBrandPlans(string $workspaceId, ?BrandProfile $brand, string $month): array
    {
        if ($brand === null) {
            return [];
        }

        return ContentPlan::query()
            ->where('workspace_id', $workspaceId)
            ->where('brand_profile_id', '!=', $brand->id)
            ->whereDate('month', $month.'-01')
            ->with(['brand', 'items'])
            ->get()
            ->map(fn (ContentPlan $other): array => [
                'id' => $other->id,
                'brand' => $other->brand->name,
                'items' => $other->items
                    ->reject(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::AiDraft)
                    ->map(fn (ContentPlanItem $item): array => [
                        'code' => $item->code,
                        'hook' => $item->hook,
                        'can_attach' => StoreContentPlanImages::attachable($item),
                    ])->values()->all(),
            ])->values()->all();
    }

    public function store(Request $request): RedirectResponse
    {
        $workspace = $this->workspace($request);
        $validated = $request->validate([
            'brand_id' => ['required', 'uuid'],
            'month' => ['required', 'date_format:Y-m'],
            'generate' => ['sometimes', 'boolean'],
            'guidance' => ['nullable', 'string', 'max:2000'],
            'topics' => ['sometimes', 'array', 'max:12'],
            'topics.*' => ['string', 'max:200'],
        ]);
        $brand = BrandProfile::query()->where('workspace_id', $workspace->id)->findOrFail($validated['brand_id']);

        $plan = ContentPlan::query()->firstOrCreate(
            ['brand_profile_id' => $brand->id, 'month' => $validated['month'].'-01'],
            ['workspace_id' => $workspace->id],
        );

        if ($request->boolean('generate')) {
            $this->refuseFullMonth($plan);
            $this->startGenerating($plan, $this->guidanceWithTopics($validated['guidance'] ?? null, $validated['topics'] ?? []));
        }

        return to_route('app.content-plans.index', ['brand' => $brand->id, 'month' => $validated['month']]);
    }

    public function import(Request $request): RedirectResponse
    {
        $workspace = $this->workspace($request);
        $validated = $request->validate([
            'brand_id' => ['required', 'uuid'],
            'source' => ['required', Rule::in(['sheet', 'csv'])],
            'file' => ['required_if:source,csv', 'nullable', 'file', 'max:5120', 'mimes:csv,txt'],
        ]);
        $brand = BrandProfile::query()->where('workspace_id', $workspace->id)->findOrFail($validated['brand_id']);

        $csv = $validated['source'] === 'csv'
            ? (string) file_get_contents($request->file('file')->getRealPath())
            : $this->fetchSheet($brand);

        try {
            $result = ImportContentPlan::execute($brand, $csv);
        } catch (InvalidContentPlanException $exception) {
            throw ValidationException::withMessages(['file' => $exception->getMessage()]);
        }

        $month = $result['months'][0] ?? null;

        return to_route('app.content-plans.index', ['brand' => $brand->id, 'month' => $month !== null ? Str::substr($month, 0, 7) : null])
            ->with('flash.success', __('content_plans.import.done', [
                'created' => $result['created'],
                'updated' => $result['updated'],
                'months' => count($result['months']),
            ]))
            ->with('flash.importSkipped', $result['skipped']);
    }

    public function export(Request $request, ContentPlan $plan, string $format): HttpResponse
    {
        $this->ownPlan($request, $plan);
        $name = Str::slug($plan->brand->name).'-'.$plan->month->format('Y-m');

        return $format === 'xlsx'
            ? response(ExportContentPlan::xlsx($plan), 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"{$name}.xlsx\"",
            ])
            : response(ExportContentPlan::csv($plan), 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$name}.csv\"",
            ]);
    }

    public function storeItem(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate(['week_id' => ['nullable', 'uuid']]);
        $weekId = $plan->weeks()->whereKey($validated['week_id'] ?? null)->value('id');

        $plan->items()->create([
            'content_plan_week_id' => $weekId,
            'position' => (int) $plan->items()->where('content_plan_week_id', $weekId)->max('position') + 1,
            'code' => $plan->nextCode(),
            'status' => ItemStatus::Planned,
        ]);

        return back();
    }

    public function updateItem(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $plan = $item->plan;
        $this->ownPlan($request, $plan);

        $validated = $request->validate([
            'field' => ['required', Rule::in(ContentPlanItem::EDITABLE)],
            'value' => ['nullable'],
        ]);
        $field = $validated['field'];
        $value = $validated['value'];

        $value = match ($field) {
            'publish_at' => $this->publishAt($value, $plan->brand->tz()),
            'status' => ItemStatus::tryFrom((string) $value) ?? throw ValidationException::withMessages(['value' => __('content_plans.errors.bad_status')]),
            'code' => $this->code($plan, $item, (string) $value),
            default => filled(is_string($value) ? trim($value) : $value) ? Str::limit((string) $value, 5000, '') : null,
        };

        if ($value instanceof ItemStatus && ! $item->status->canBeSetByHand($value)) {
            throw ValidationException::withMessages(['value' => __('content_plans.errors.boss_only')]);
        }

        if ($field === 'publish_at' && $value !== null && $this->timeTaken($item, $value)) {
            throw ValidationException::withMessages(['value' => __('content_plans.errors.time_taken')]);
        }

        $item->update([$field => $value]);

        return back();
    }

    /** One publishing time holds one post of the brand. */
    private function timeTaken(ContentPlanItem $item, CarbonImmutable $at): bool
    {
        return ContentPlanItem::query()
            ->whereIn('content_plan_id', ContentPlan::query()->where('brand_profile_id', $item->plan->brand_profile_id)->select('id'))
            ->whereKeyNot($item->id)
            ->where('status', '!=', ItemStatus::AiDraft)
            ->where('publish_at', $at)
            ->exists();
    }

    public function replaceIdea(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);
        set_time_limit(180);

        try {
            ReplaceContentPlanIdea::execute($item);
        } catch (\Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages(['idea' => $exception instanceof \RuntimeException ? $exception->getMessage() : __('content_plans.ai.replace_failed')]);
        }

        return back();
    }

    public function destroyItem(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);
        $item->images->each(fn (ContentPlanImage $image): bool => $image->delete());
        $item->delete();

        return back();
    }

    public function order(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate([
            'rows' => ['required', 'array'],
            'rows.*.type' => ['required', Rule::in(['week', 'item'])],
            'rows.*.id' => ['required', 'uuid'],
        ]);

        ContentPlanOrder::apply($plan, $validated['rows']);

        return back();
    }

    public function storeWeek(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate(['label' => ['required', 'string', 'max:500']]);

        $plan->weeks()->create(['label' => $validated['label'], 'position' => (int) $plan->weeks()->max('position') + 1]);

        return back();
    }

    public function updateWeek(Request $request, ContentPlanWeek $week): RedirectResponse
    {
        $this->ownPlan($request, $week->plan);
        $validated = $request->validate(['label' => ['required', 'string', 'max:500']]);
        $week->update(['label' => $validated['label']]);

        return back();
    }

    public function destroyWeek(Request $request, ContentPlanWeek $week): RedirectResponse
    {
        $this->ownPlan($request, $week->plan);
        $week->delete();

        return back();
    }

    public function generate(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate([
            'guidance' => ['nullable', 'string', 'max:2000'],
            'topics' => ['sometimes', 'array', 'max:12'],
            'topics.*' => ['string', 'max:200'],
        ]);

        if ($this->isGenerating($plan)) {
            throw ValidationException::withMessages(['guidance' => __('content_plans.ai.busy')]);
        }

        $this->refuseFullMonth($plan);
        $this->startGenerating($plan, $this->guidanceWithTopics($validated['guidance'] ?? null, $validated['topics'] ?? []));

        return back()->with('flash.success', __('content_plans.ai.started'));
    }

    /**
     * Topic ideas for a month, to pick from before the table is generated. Nothing is saved.
     */
    public function topics(Request $request): JsonResponse
    {
        $workspace = $this->workspace($request);
        $validated = $request->validate([
            'brand_id' => ['required', 'uuid'],
            'month' => ['required', 'date_format:Y-m'],
            'guidance' => ['nullable', 'string', 'max:2000'],
        ]);
        $brand = BrandProfile::query()->where('workspace_id', $workspace->id)->findOrFail($validated['brand_id']);
        set_time_limit(180);

        try {
            return response()->json(['topics' => SuggestMonthlyTopics::execute($brand, $validated['month'], $validated['guidance'] ?? null)]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(['message' => $exception instanceof \RuntimeException ? $exception->getMessage() : __('content_plans.ai.topics_failed')], 422);
        }
    }

    /**
     * @param  list<string>  $topics
     */
    private function guidanceWithTopics(?string $guidance, array $topics): ?string
    {
        $topics = array_values(array_filter(array_map('trim', $topics), 'filled'));

        if ($topics === []) {
            return $guidance;
        }

        return trim("The planner chose these topics for the month. Build the month around them: cover every one in at least one post, spread them over the weeks, and add pillar variety around them:\n- ".implode("\n- ", $topics)."\n\n".($guidance ?? ''));
    }

    public function acceptDrafts(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate(['ids' => ['sometimes', 'array', 'min:1'], 'ids.*' => ['uuid']]);

        AcceptContentPlanDrafts::execute($plan, $validated['ids'] ?? null);

        return back();
    }

    public function discardDrafts(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);

        DB::transaction(function () use ($plan): void {
            $plan->items()->where('status', ItemStatus::AiDraft)->delete();
            $plan->weeks()->whereDoesntHave('items')->where('label', 'like', '%Nháp AI')->delete();
        });

        return back();
    }

    public function sendReview(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $review = SendContentPlanReview::execute($plan, $request->user());

        return back()->with('flash.success', __('content_plans.review.sent', [
            'count' => count($review->items),
            'email' => $review->approver_email,
            'round' => $review->round,
        ]));
    }

    public function revise(Request $request, ContentPlanItem $item): JsonResponse
    {
        $this->ownPlan($request, $item->plan);
        $validated = $request->validate(['feedback' => ['nullable', 'string', 'max:2000']]);

        try {
            return response()->json(['fields' => ReviseContentPlanItem::execute($item, $validated['feedback'] ?? null)]);
        } catch (\RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    public function writeCaption(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);
        $validated = $request->validate(['guidance' => ['nullable', 'string', 'max:2000']]);
        set_time_limit(240);

        try {
            $caption = WriteContentPlanCaption::execute($item, $request->user(), $validated['guidance'] ?? null);
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['caption' => $exception->getMessage()]);
        }

        return back()->with('flash.success', __('content_plans.caption.written', ['code' => $item->code, 'version' => $caption->version]));
    }

    public function updateCaption(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);
        $validated = $request->validate([
            'caption' => ['required', 'string', 'max:63000'],
            'hashtags' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! WriteContentPlanCaption::writable($item)) {
            throw ValidationException::withMessages(['caption' => __('content_plans.caption.not_approved', ['code' => $item->code])]);
        }

        $unchanged = trim(str_replace("\r\n", "\n", $validated['caption'])) === (string) $item->caption
            && SaveContentPlanCaption::hashtags((string) ($validated['hashtags'] ?? '')) === $item->hashtags;

        if (! $unchanged) {
            SaveContentPlanCaption::execute($item, $validated['caption'], $validated['hashtags'] ?? null, ContentPlanCaption::SOURCE_MANUAL, $request->user());
        }

        return back()->with('flash.success', __('content_plans.caption.saved', ['code' => $item->code]));
    }

    public function restoreCaption(Request $request, ContentPlanCaption $caption): RedirectResponse
    {
        $this->ownPlan($request, $caption->item->plan);
        SaveContentPlanCaption::apply($caption->item, $caption);

        return back()->with('flash.success', __('content_plans.caption.restored', ['code' => $caption->item->code, 'version' => $caption->version]));
    }

    public function writeCaptions(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);

        if ($this->isWriting($plan)) {
            throw ValidationException::withMessages(['caption' => __('content_plans.caption.busy')]);
        }

        $count = WriteContentPlanCaption::missing($plan)->count();

        if ($count === 0) {
            throw ValidationException::withMessages(['caption' => __('content_plans.caption.nothing_to_write')]);
        }

        $plan->update(['writing_status' => ContentPlan::AI_GENERATING, 'writing_error' => null, 'writing_requested_at' => now()]);
        WriteContentPlanCaptions::dispatch($plan, $request->user());

        return back()->with('flash.success', __('content_plans.caption.month_started', ['count' => $count]));
    }

    /**
     * Uploads a few images at a time: to one post, or from a folder where each file's path names its post.
     */
    public function storeImages(Request $request, ContentPlan $plan): JsonResponse
    {
        $this->ownPlan($request, $plan);
        $validated = $request->validate([
            'files' => ['required', 'array', 'max:10'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:'.self::IMAGE_MAX_KB],
            'paths' => ['nullable', 'array'],
            'paths.*' => ['nullable', 'string', 'max:1000'],
            'item_id' => ['nullable', 'uuid'],
        ], [
            'files.*.mimes' => __('content_plans.images.not_image'),
            'files.*.max' => __('content_plans.images.too_big', ['mb' => self::IMAGE_MAX_KB / 1024]),
        ]);

        $item = null;

        if (filled($validated['item_id'] ?? null)) {
            $item = $plan->items()->whereKey($validated['item_id'])->firstOrFail();

            if (! StoreContentPlanImages::attachable($item)) {
                throw ValidationException::withMessages(['files' => __('content_plans.images.published', ['code' => $item->code])]);
            }
        }

        return response()->json(StoreContentPlanImages::execute($plan, $request->file('files'), $validated['paths'] ?? [], $item));
    }

    public function orderImages(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);
        $validated = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['uuid']]);

        StoreContentPlanImages::order($item, $validated['ids']);

        return back();
    }

    /**
     * Attaches an image to another post, or sends it back to the images waiting to be attached.
     */
    public function moveImage(Request $request, ContentPlanImage $image): RedirectResponse
    {
        $this->ownPlan($request, $image->plan);
        $validated = $request->validate(['item_id' => ['nullable', 'uuid']]);
        $target = filled($validated['item_id'] ?? null) ? $image->plan->items()->whereKey($validated['item_id'])->firstOrFail() : null;

        foreach (array_filter([$target, $image->item]) as $post) {
            if (! StoreContentPlanImages::attachable($post)) {
                throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $post->code])]);
            }
        }

        StoreContentPlanImages::move($image, $target);

        return back()->with('flash.success', $target === null
            ? __('content_plans.images.detached')
            : __('content_plans.images.moved', ['code' => $target->code]));
    }

    public function destroyImage(Request $request, ContentPlanImage $image): RedirectResponse
    {
        $this->ownPlan($request, $image->plan);
        $item = $image->item;

        if ($item !== null && ! StoreContentPlanImages::attachable($item)) {
            throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $item->code])]);
        }

        $image->delete();
        $item?->refresh()->syncProgress();

        return back();
    }

    public function schedule(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);

        try {
            ScheduleContentPlanItem::execute($item, $request->user());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['publish' => $exception->getMessage()]);
        }

        return back()->with('flash.success', __('content_plans.publish.scheduled', ['code' => $item->code, 'date' => $item->publish_at?->setTimezone($item->plan->brand->tz())->format('d/m/Y H:i')]));
    }

    public function unschedule(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);

        try {
            ScheduleContentPlanItem::cancel($item);
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['publish' => $exception->getMessage()]);
        }

        return back()->with('flash.success', __('content_plans.publish.unscheduled', ['code' => $item->code]));
    }

    public function retryPublish(Request $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);

        try {
            ScheduleContentPlanItem::retry($item, $request->user());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['publish' => $exception->getMessage()]);
        }

        return back()->with('flash.success', __('content_plans.publish.retrying', ['code' => $item->code]));
    }

    /**
     * Schedules every post of the plan that is ready (approved, with caption and images).
     */
    public function scheduleAll(Request $request, ContentPlan $plan): RedirectResponse
    {
        $this->ownPlan($request, $plan);
        $ready = ScheduleContentPlanItem::ready($plan);

        if ($ready->isEmpty()) {
            throw ValidationException::withMessages(['publish' => __('content_plans.publish.nothing_ready')]);
        }

        $ready->each(fn (ContentPlanItem $item) => ScheduleContentPlanItem::execute($item, $request->user()));

        return back()->with('flash.success', __('content_plans.publish.month_scheduled', ['count' => $ready->count()]));
    }

    private function isWriting(ContentPlan $plan): bool
    {
        return $plan->writing_status === ContentPlan::AI_GENERATING
            && $plan->writing_requested_at !== null
            && $plan->writing_requested_at->gt(now()->subMinutes(self::WRITING_MINUTES));
    }

    /** One publishing time holds one post, so a month with none free gets no more ideas. */
    private function refuseFullMonth(ContentPlan $plan): void
    {
        $start = CarbonImmutable::parse($plan->month->format('Y-m-d'), $plan->brand->tz())->startOfMonth();

        if (GenerateMonthlyIdeas::isFull($plan, GenerateMonthlyIdeas::openSlots($plan, $start, $start->endOfMonth()))) {
            throw ValidationException::withMessages(['guidance' => __('content_plans.ai.full')]);
        }
    }

    private function startGenerating(ContentPlan $plan, ?string $guidance): void
    {
        $plan->update(['ai_status' => ContentPlan::AI_GENERATING, 'ai_error' => null, 'ai_requested_at' => now()]);
        GenerateContentPlanMonth::dispatch($plan, $guidance);
    }

    /**
     * Still running, unless it was asked for so long ago that the job must have died.
     */
    private function isGenerating(ContentPlan $plan): bool
    {
        return $plan->ai_status === ContentPlan::AI_GENERATING
            && $plan->ai_requested_at !== null
            && $plan->ai_requested_at->gt(now()->subMinutes(self::GENERATION_MINUTES));
    }

    /**
     * @return array<string, mixed>
     */
    private function planProps(ContentPlan $plan): array
    {
        $timezone = $plan->brand->tz();
        $plan->items->each(fn (ContentPlanItem $item) => $item->setRelation('plan', $plan));
        // proposals the team has not picked yet are listed apart, not in the plan's table
        [$proposals, $official] = $plan->items->partition(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::AiDraft);
        $total = $official->count();

        return [
            'id' => $plan->id,
            'title' => PlanDates::title($plan),
            'ai' => [
                'generating' => $this->isGenerating($plan),
                'error' => $plan->ai_status === ContentPlan::AI_FAILED
                    ? $plan->ai_error
                    : ($plan->ai_status === ContentPlan::AI_GENERATING && ! $this->isGenerating($plan) ? __('content_plans.ai.timed_out') : null),
                'drafts' => $proposals->count(),
            ],
            'proposals' => $proposals->sortBy(fn (ContentPlanItem $item): string => $item->publish_at?->format('YmdHi') ?? '999999999999')->map(fn (ContentPlanItem $item): array => [
                'id' => $item->id,
                'publish_cell' => PlanDates::publishCell($item->publish_at, $timezone),
                'publish_local' => $item->publish_at?->setTimezone($timezone)->format('Y-m-d\TH:i'),
                'pillar' => $item->pillar,
                'hook' => $item->hook,
                'angle' => $item->angle,
                'caption_points' => $item->caption_points,
            ])->values(),
            'review' => $this->reviewProps($plan),
            'writing' => [
                'running' => $this->isWriting($plan),
                'error' => $plan->writing_status === ContentPlan::AI_FAILED
                    ? $plan->writing_error
                    : ($plan->writing_status === ContentPlan::AI_GENERATING && ! $this->isWriting($plan) ? __('content_plans.ai.timed_out') : null),
                'missing' => $plan->items->filter(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::Approved && blank($item->caption))->count(),
            ],
            'progress' => [
                'total' => $total,
                'approved' => $plan->items->filter(fn (ContentPlanItem $item): bool => $item->status->isApproved())->count(),
                'written' => $plan->items->filter(fn (ContentPlanItem $item): bool => filled($item->caption))->count(),
                'scheduled' => $plan->items->where('status', ItemStatus::Scheduled)->count(),
                'with_images' => $plan->items->filter(fn (ContentPlanItem $item): bool => $item->images->isNotEmpty())->count(),
                'published' => $plan->items->where('status', ItemStatus::Published)->count(),
            ],
            'publish' => [
                'ready' => $plan->items->filter(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::HasMedia && ScheduleContentPlanItem::problems($item) === [])->count(),
                'dry_run' => (bool) config('content_plans.dry_run'),
                'page' => $plan->brand->socialAccount?->accountDisplayName(),
                'timezone' => $timezone,
            ],
            'loose_images' => $plan->looseImages->map(fn (ContentPlanImage $image): array => $this->imageProps($image))->values(),
            'groups' => collect(ContentPlanOrder::groups($plan))
                ->map(fn (array $group): array => [
                    'week' => $group['week'] === null ? null : ['id' => $group['week']->id, 'label' => $group['week']->label],
                    'items' => $group['items']->map(fn (ContentPlanItem $item): array => [
                        'id' => $item->id,
                        'code' => $item->code,
                        'publish_cell' => PlanDates::publishCell($item->publish_at, $timezone),
                        'publish_local' => $item->publish_at?->setTimezone($timezone)->format('Y-m-d\TH:i'),
                        'pillar' => $item->pillar,
                        'status' => $item->status->value,
                        'angle' => $item->angle,
                        'hook' => $item->hook,
                        'image_text' => $item->image_text,
                        'caption_points' => $item->caption_points,
                        'cta' => $item->cta,
                        'why_now' => $item->why_now,
                        'notes' => $item->notes,
                        'post_url' => $item->post_url,
                        'boss_approved' => $item->boss_approved,
                        'boss_feedback' => $item->boss_feedback,
                        'caption' => $item->caption,
                        'hashtags' => $item->hashtags,
                        'writable' => WriteContentPlanCaption::writable($item),
                        'captions' => $item->captions->map(fn (ContentPlanCaption $caption): array => [
                            'id' => $caption->id,
                            'version' => $caption->version,
                            'source' => $caption->source,
                            'caption' => $caption->caption,
                            'hashtags' => $caption->hashtags,
                            'guidance' => $caption->guidance,
                            'created_at' => $caption->created_at?->setTimezone($timezone)->format('d/m/Y H:i'),
                        ])->values(),
                        'images' => $item->images->map(fn (ContentPlanImage $image): array => $this->imageProps($image))->values(),
                        'can_attach' => StoreContentPlanImages::attachable($item),
                        'publish' => [
                            'problems' => ScheduleContentPlanItem::problems($item),
                            'attempts' => $item->publish_attempts,
                            'max_attempts' => PublishContentPlanItem::MAX_ATTEMPTS,
                            'error' => $item->publish_error,
                            'next_attempt' => $item->next_attempt_at?->setTimezone($timezone)->format('d/m/Y H:i'),
                            'published_at' => $item->published_at?->setTimezone($timezone)->format('d/m/Y H:i'),
                        ],
                    ])->values(),
                ])->values(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function imageProps(ContentPlanImage $image): array
    {
        return [
            'id' => $image->id,
            'url' => $image->url(),
            'name' => $image->original_name,
            'path' => $image->relative_path,
            'width' => $image->width,
            'height' => $image->height,
            'size' => $image->size,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function reviewProps(ContentPlan $plan): array
    {
        $timezone = $plan->brand->tz();
        $format = fn (?CarbonImmutable $at): ?string => $at?->setTimezone($timezone)->format('d/m/Y H:i');

        return [
            'sendable' => SendContentPlanReview::sendable($plan)->count(),
            'waiting' => SendContentPlanReview::waiting($plan)->count(),
            'approver' => $plan->brand->approver_email ?: $plan->brand->workspace?->idea_approver_email,
            'rounds' => $plan->reviews()->reorder('round', 'desc')->get()->map(fn (ContentPlanReview $review): array => [
                'id' => $review->id,
                'round' => $review->round,
                'state' => $review->state(),
                'approver' => $review->approver_email,
                'sent_at' => $format($review->sent_at),
                'expires_at' => $format($review->expires_at),
                'submitted_at' => $format($review->submitted_at),
                'url' => $review->state() === 'waiting' ? $review->url() : null,
                'items' => collect($review->items)->map(fn (array $post): array => [
                    'code' => $post['code'],
                    'hook' => $post['hook'],
                    'approved' => $review->results[$post['id']]['approved'] ?? null,
                    'feedback' => $review->results[$post['id']]['feedback'] ?? null,
                ])->values(),
            ])->values(),
        ];
    }

    private function aiModelLabel(): string
    {
        [$provider, $model] = GenerateMonthlyIdeas::model();

        return $model ?? (string) config("ai.providers.{$provider}.models.text.default") ?: $provider;
    }

    private function workspace(Request $request): Workspace
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        return $workspace;
    }

    private function ownPlan(Request $request, ContentPlan $plan): void
    {
        abort_unless($plan->workspace_id === $this->workspace($request)->id, 404);
    }

    /**
     * The month asked for, else the current month when it has a plan, else the latest plan, else the current month.
     *
     * @param  list<string>  $months
     */
    private function month(mixed $asked, array $months, ?BrandProfile $brand): string
    {
        if (is_string($asked) && preg_match('/^\d{4}-\d{2}$/', $asked) === 1) {
            return $asked;
        }

        $current = CarbonImmutable::now($brand?->tz() ?? 'Asia/Ho_Chi_Minh')->format('Y-m');

        return in_array($current, $months, true) || $months === [] ? $current : end($months);
    }

    private function publishAt(mixed $value, string $timezone): ?CarbonImmutable
    {
        if (blank($value)) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d\TH:i', (string) $value, $timezone)->utc();
        } catch (\Throwable) {
            throw ValidationException::withMessages(['value' => __('content_plans.errors.bad_date')]);
        }
    }

    private function code(ContentPlan $plan, ContentPlanItem $item, string $value): string
    {
        $code = Str::upper(trim($value));

        if ($code === '' || $plan->items()->where('code', $code)->whereKeyNot($item->id)->exists()) {
            throw ValidationException::withMessages(['value' => __('content_plans.errors.code_taken')]);
        }

        return Str::limit($code, 20, '');
    }

    private function fetchSheet(BrandProfile $brand): string
    {
        if (blank($brand->sheet_url)) {
            throw ValidationException::withMessages(['source' => __('content_plans.import.no_sheet')]);
        }

        try {
            $sheet = GoogleSheetUrl::parse($brand->sheet_url);
            $host = config('trypost.content_plan.google_sheets_url');
            $response = Http::timeout(20)->get("{$host}/spreadsheets/d/{$sheet['sheet_id']}/gviz/tq", ['tqx' => 'out:csv', 'gid' => $sheet['gid']]);
        } catch (InvalidContentPlanException|ConnectionException $exception) {
            throw ValidationException::withMessages(['source' => $exception->getMessage()]);
        }

        if ($response->failed()) {
            throw ValidationException::withMessages(['source' => __('content_plans.import.sheet_failed', ['status' => $response->status()])]);
        }

        return $response->body();
    }
}
