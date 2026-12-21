<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Module\Publish\PostForContentPlanItem;
use App\Actions\ContentPlan\Module\Image\MoveLibraryImages;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Enums\ContentPlan\ItemStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ContentPlan\DestroyLibraryImagesRequest;
use App\Http\Requests\App\ContentPlan\IndexLibraryImagesRequest;
use App\Http\Requests\App\ContentPlan\MoveImageRequest;
use App\Http\Requests\App\ContentPlan\MoveLibraryImagesRequest;
use App\Http\Requests\App\ContentPlan\OrderPostImagesRequest;
use App\Http\Requests\App\ContentPlan\StorePlanImagesRequest;
use App\Http\Requests\App\ContentPlan\UploadLibraryImagesRequest;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The design images of a workspace: the library page that lists and uploads them, and what happens to one image
 * (attach to a post, detach, delete). An image belongs to the workspace, so it can exist before any post matches it.
 */
class ContentPlanImageController extends Controller
{
    private const string DEFAULT_TIMEZONE = 'Asia/Ho_Chi_Minh';

    public function index(IndexLibraryImagesRequest $request): Response
    {
        $workspace = $this->workspace($request);
        $filters = $request->validated();

        $images = $this->filteredImages($workspace, $filters)
            ->with(['item', 'plan.brand'])
            ->paginate((int) config('app.pagination.default'))
            ->through(fn (ContentPlanImage $image): array => $this->imageProps($image));

        $posts = ContentPlanItem::query()
            ->whereHas('plan', fn ($query) => $query->where('workspace_id', $workspace->id))
            ->where('status', '!=', ItemStatus::Published)
            ->withCount('images')
            ->with('plan.brand')
            ->get()
            ->filter(fn (ContentPlanItem $item): bool => $item->images_count < StoreContentPlanImages::MAX_PER_POST)
            ->sortBy([
                fn (ContentPlanItem $a, ContentPlanItem $b): int => strcmp((string) $a->plan->brand?->name, (string) $b->plan->brand?->name),
                fn (ContentPlanItem $a, ContentPlanItem $b): int => $b->plan->month <=> $a->plan->month,
                fn (ContentPlanItem $a, ContentPlanItem $b): int => $a->position <=> $b->position,
            ])
            ->map(fn (ContentPlanItem $item): array => $this->postProps($item))
            ->values();

        $inWorkspace = ContentPlanImage::query()->where('workspace_id', $workspace->id);

        return Inertia::render('content-plans/Images', [
            'images' => Inertia::scroll(fn () => $images),
            'names' => ContentPlanImage::query()->where('workspace_id', $workspace->id)->pluck('original_name')->all(),
            'posts' => $posts,
            'counts' => [
                'total' => (clone $inWorkspace)->count(),
                'waiting' => (clone $inWorkspace)->whereNull('content_plan_item_id')->count(),
            ],
            'filters' => [
                'q' => (string) data_get($filters, 'q', ''),
                'brand' => (string) data_get($filters, 'brand', ''),
                'month' => (string) data_get($filters, 'month', ''),
                'status' => (string) data_get($filters, 'status', ''),
            ],
            'brands' => BrandProfile::query()->where('workspace_id', $workspace->id)->orderBy('name')->get(['id', 'name'])->map(fn (BrandProfile $brand): array => ['id' => $brand->id, 'name' => $brand->name])->all(),
            'months' => $this->months($workspace),
            'maxMb' => UploadLibraryImagesRequest::IMAGE_MAX_KB / 1024,
            'maxPerPost' => StoreContentPlanImages::MAX_PER_POST,
        ]);
    }

    /**
     * Uploads a few images at a time into the library: each file is matched across the workspace by its name.
     */
    public function upload(UploadLibraryImagesRequest $request): JsonResponse
    {
        $workspace = $this->workspace($request);

        return response()->json(StoreContentPlanImages::executeInLibrary($workspace, $request->file('files'), $request->validated('paths') ?? []));
    }

    /**
     * Runs the matcher again over the images still waiting.
     */
    public function rematch(Request $request): RedirectResponse
    {
        $workspace = $this->workspace($request);
        $waiting = ContentPlanImage::query()->where('workspace_id', $workspace->id)->whereNull('content_plan_item_id')->exists();

        if (! $waiting) {
            return back()->with('flash.success', __('content_plans.library.rematch_none'));
        }

        $result = StoreContentPlanImages::rematch($workspace);
        $attached = array_sum(array_column($result['attached'], 'count'));

        return back()->with('flash.success', __('content_plans.library.rematch_done', ['attached' => $attached, 'waiting' => count($result['loose'])]));
    }

    /**
     * Uploads a few images at a time to one post, or from a folder of one plan where each file's path names its post.
     */
    public function store(StorePlanImagesRequest $request, ContentPlan $plan): JsonResponse
    {
        $this->ownPlan($request, $plan);

        $item = null;
        $itemId = $request->validated('item_id');

        if (filled($itemId)) {
            $item = $plan->items()->whereKey($itemId)->firstOrFail();

            if (! StoreContentPlanImages::attachable($item)) {
                throw ValidationException::withMessages(['files' => __('content_plans.images.published', ['code' => $item->code])]);
            }
        }

        return response()->json(StoreContentPlanImages::execute($plan, $request->file('files'), $request->validated('paths') ?? [], $item));
    }

    public function order(OrderPostImagesRequest $request, ContentPlanItem $item): RedirectResponse
    {
        $this->ownPlan($request, $item->plan);

        StoreContentPlanImages::order($item, $request->validated('ids'));

        return back();
    }

    /**
     * Attaches an image to a post, or sends it back to the images waiting to be attached.
     */
    public function move(MoveImageRequest $request, ContentPlanImage $image): RedirectResponse
    {
        $this->ownImage($request, $image);

        $itemId = $request->validated('item_id');
        $target = null;

        if (filled($itemId)) {
            $target = ContentPlanItem::query()
                ->whereKey($itemId)
                ->whereHas('plan', fn ($query) => $query->where('workspace_id', $image->workspace_id))
                ->firstOrFail();
        }

        foreach (array_filter([$target, $image->item]) as $post) {
            if (! StoreContentPlanImages::attachable($post)) {
                throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $post->code])]);
            }
        }

        if (! StoreContentPlanImages::move($image, $target)) {
            throw ValidationException::withMessages(['images' => __('content_plans.library.full', ['code' => $target?->code, 'max' => StoreContentPlanImages::MAX_PER_POST])]);
        }

        if ($target === null) {
            return back()->with('flash.success', __('content_plans.images.detached'));
        }

        return back()->with('flash.success', __('content_plans.images.moved', ['code' => $target->code]));
    }

    /**
     * Attaches the images picked in the library to a post, or detaches them (`item_id` empty). What does not fit is left where it
     * was and reported.
     */
    public function moveMany(MoveLibraryImagesRequest $request): RedirectResponse
    {
        $workspace = $this->workspace($request);

        $itemId = $request->validated('item_id');
        $target = null;

        if (filled($itemId)) {
            $target = ContentPlanItem::query()
                ->whereKey($itemId)
                ->whereHas('plan', fn ($query) => $query->where('workspace_id', $workspace->id))
                ->firstOrFail();

            if (! StoreContentPlanImages::attachable($target)) {
                throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $target->code])]);
            }
        }

        $result = MoveLibraryImages::execute($workspace, $request->validated('ids'), $target);

        $parts = [];

        if ($target === null) {
            $parts[] = __('content_plans.library.bulk_detached', ['count' => $result['moved']]);
        }

        if ($target !== null) {
            $parts[] = __('content_plans.library.bulk_attached', ['count' => $result['moved'], 'code' => $target->code]);
        }

        if ($result['skipped_full'] > 0) {
            $parts[] = __('content_plans.library.bulk_skipped_full', ['count' => $result['skipped_full'], 'code' => $target?->code, 'max' => StoreContentPlanImages::MAX_PER_POST]);
        }

        if ($result['skipped_locked'] > 0) {
            $parts[] = __('content_plans.library.bulk_skipped_locked', ['count' => $result['skipped_locked']]);
        }

        return back()->with('flash.success', implode(' ', $parts));
    }

    public function destroy(Request $request, ContentPlanImage $image): RedirectResponse
    {
        $this->ownImage($request, $image);
        $item = $image->item;

        if ($item !== null && ! StoreContentPlanImages::attachable($item)) {
            throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $item->code])]);
        }

        $image->delete();
        $item?->refresh()->syncProgress();

        if ($item !== null) {
            PostForContentPlanItem::refreshUnsent($item->refresh());
        }

        return back();
    }

    /**
     * Deletes the images picked in the library. An image of a published post is kept: what went out stays as it was.
     */
    public function destroyMany(DestroyLibraryImagesRequest $request): RedirectResponse
    {
        $workspace = $this->workspace($request);

        $picked = ContentPlanImage::query()
            ->where('workspace_id', $workspace->id)
            ->whereKey($request->validated('ids'))
            ->with('item')
            ->get();

        $images = $picked->filter(fn (ContentPlanImage $image): bool => $image->item === null || StoreContentPlanImages::attachable($image->item));
        $kept = $picked->count() - $images->count();

        $images->each(fn (ContentPlanImage $image): ?bool => $image->delete());

        $images
            ->pluck('item')
            ->filter()
            ->unique('id')
            ->each(function (ContentPlanItem $item): void {
                $item->refresh()->syncProgress();
                PostForContentPlanItem::refreshUnsent($item->refresh());
            });

        if ($kept > 0) {
            return back()->with('flash.success', __('content_plans.library.bulk_delete_kept', ['count' => $kept]));
        }

        return back();
    }

    /**
     * The workspace's images narrowed by the search and filters, ordered so a group stays together: images with no plan first, then
     * by brand name, month (newest first) and position.
     *
     * @param  array<string, mixed>  $filters
     * @return Builder<ContentPlanImage>
     */
    private function filteredImages(Workspace $workspace, array $filters): Builder
    {
        $query = ContentPlanImage::query()
            ->select('content_plan_images.*')
            ->leftJoin('content_plans', 'content_plans.id', '=', 'content_plan_images.content_plan_id')
            ->leftJoin('brand_profiles', 'brand_profiles.id', '=', 'content_plans.brand_profile_id')
            ->where('content_plan_images.workspace_id', $workspace->id);

        foreach (preg_split('/\s+/', trim((string) data_get($filters, 'q', '')), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $query->whereLike('content_plan_images.original_name', '%'.addcslashes($word, '%_\\').'%');
        }

        $brand = data_get($filters, 'brand');

        if ($brand === IndexLibraryImagesRequest::BRAND_NONE) {
            $query->whereNull('content_plan_images.content_plan_id');
        }

        if (filled($brand) && $brand !== IndexLibraryImagesRequest::BRAND_NONE) {
            $query->where('content_plans.brand_profile_id', $brand);
        }

        $month = data_get($filters, 'month');

        if (filled($month)) {
            $start = CarbonImmutable::createFromFormat('!Y-m', (string) $month);
            $query->whereBetween('content_plans.month', [$start->toDateString(), $start->endOfMonth()->toDateString()]);
        }

        $status = data_get($filters, 'status');

        if ($status === IndexLibraryImagesRequest::STATUS_ATTACHED) {
            $query->whereNotNull('content_plan_images.content_plan_item_id');
        }

        if ($status === IndexLibraryImagesRequest::STATUS_WAITING) {
            $query->whereNull('content_plan_images.content_plan_item_id');
        }

        return $query
            ->orderByRaw('CASE WHEN content_plan_images.content_plan_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('brand_profiles.name')
            ->orderByDesc('content_plans.month')
            ->orderBy('content_plans.id')
            ->orderBy('content_plan_images.position')
            ->orderBy('content_plan_images.created_at')
            ->orderBy('content_plan_images.id');
    }

    /**
     * The months (YYYY-MM, newest first) of the plans that hold images, for the month filter.
     *
     * @return list<string>
     */
    private function months(Workspace $workspace): array
    {
        return ContentPlan::query()
            ->where('workspace_id', $workspace->id)
            ->whereIn('id', ContentPlanImage::query()->where('workspace_id', $workspace->id)->whereNotNull('content_plan_id')->select('content_plan_id'))
            ->orderByDesc('month')
            ->get(['month'])
            ->map(fn (ContentPlan $plan): string => $plan->month->format('Y-m'))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * The group an image is listed under: the brand and month of the plan it sits in; images with no plan form their own.
     *
     * @return array<string, mixed>
     */
    private function groupProps(ContentPlanImage $image): array
    {
        $plan = $image->plan;

        if ($plan === null) {
            return ['key' => 'unsorted', 'brand' => '', 'month' => null];
        }

        return ['key' => $plan->id, 'brand' => (string) $plan->brand?->name, 'month' => $plan->month->format('Y-m')];
    }

    /**
     * @return array<string, mixed>
     */
    private function imageProps(ContentPlanImage $image): array
    {
        $item = $image->item;
        $post = null;

        if ($item !== null) {
            $post = ['id' => $item->id, 'code' => $item->code, 'at' => $this->localTime($item, $image->plan)];
        }

        return [
            'id' => $image->id,
            'url' => $image->url(),
            'name' => $image->original_name,
            'path' => $image->relative_path,
            'width' => $image->width,
            'height' => $image->height,
            'size' => $image->size,
            'group' => $this->groupProps($image),
            'locked' => $item !== null && ! StoreContentPlanImages::attachable($item),
            'item' => $post,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function postProps(ContentPlanItem $item): array
    {
        return [
            'id' => $item->id,
            'brand' => (string) $item->plan->brand?->name,
            'month' => $item->plan->month->format('Y-m'),
            'code' => $item->code,
            'at' => $this->localTime($item, $item->plan),
        ];
    }

    private function localTime(ContentPlanItem $item, ?ContentPlan $plan): ?string
    {
        return $item->publish_at?->setTimezone($plan?->brand?->tz() ?? self::DEFAULT_TIMEZONE)->format('d/m H:i');
    }

    private function ownPlan(Request $request, ContentPlan $plan): void
    {
        abort_unless($plan->workspace_id === $this->workspace($request)->id, 404);
    }

    private function ownImage(Request $request, ContentPlanImage $image): void
    {
        abort_unless($image->workspace_id === $this->workspace($request)->id, 404);
    }

    private function workspace(Request $request): Workspace
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        return $workspace;
    }
}
