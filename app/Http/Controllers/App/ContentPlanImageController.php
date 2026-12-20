<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Enums\ContentPlan\ItemStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ContentPlan\DestroyLibraryImagesRequest;
use App\Http\Requests\App\ContentPlan\MoveImageRequest;
use App\Http\Requests\App\ContentPlan\OrderPostImagesRequest;
use App\Http\Requests\App\ContentPlan\StorePlanImagesRequest;
use App\Http\Requests\App\ContentPlan\UploadLibraryImagesRequest;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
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

    public function index(Request $request): Response
    {
        $workspace = $this->workspace($request);

        $images = ContentPlanImage::query()
            ->where('workspace_id', $workspace->id)
            ->with(['item', 'plan.brand'])
            ->orderBy('position')
            ->orderBy('created_at')
            ->get();

        $groups = $images
            ->groupBy(fn (ContentPlanImage $image): string => $this->groupKey($image))
            ->map(fn ($group): array => $this->groupProps($group->first(), $group->all()))
            ->sortBy([['sort_unsorted', 'desc'], ['brand', 'asc'], ['month', 'desc']])
            ->map(fn (array $group): array => collect($group)->except('sort_unsorted')->all())
            ->values();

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

        return Inertia::render('content-plans/Images', [
            'groups' => $groups,
            'posts' => $posts,
            'counts' => [
                'total' => $images->count(),
                'waiting' => $images->whereNull('content_plan_item_id')->count(),
            ],
            'maxMb' => UploadLibraryImagesRequest::IMAGE_MAX_KB / 1024,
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

        if ($target !== null && $target->images()->reorder()->count() >= StoreContentPlanImages::MAX_PER_POST) {
            throw ValidationException::withMessages(['images' => __('content_plans.library.full', ['code' => $target->code, 'max' => StoreContentPlanImages::MAX_PER_POST])]);
        }

        StoreContentPlanImages::move($image, $target);

        if ($target === null) {
            return back()->with('flash.success', __('content_plans.images.detached'));
        }

        return back()->with('flash.success', __('content_plans.images.moved', ['code' => $target->code]));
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

        return back();
    }

    /**
     * Deletes the images picked in the library. An image of a published post is kept: what went out stays as it was.
     */
    public function destroyMany(DestroyLibraryImagesRequest $request): RedirectResponse
    {
        $workspace = $this->workspace($request);

        $images = ContentPlanImage::query()
            ->where('workspace_id', $workspace->id)
            ->whereKey($request->validated('ids'))
            ->with('item')
            ->get()
            ->filter(fn (ContentPlanImage $image): bool => $image->item === null || StoreContentPlanImages::attachable($image->item));

        $images->each(fn (ContentPlanImage $image): ?bool => $image->delete());

        $images
            ->pluck('item')
            ->filter()
            ->unique('id')
            ->each(fn (ContentPlanItem $item): mixed => $item->refresh()->syncProgress());

        return back();
    }

    /**
     * Images are grouped by the brand and month of the plan they sit in; those with no plan form their own group.
     */
    private function groupKey(ContentPlanImage $image): string
    {
        if ($image->plan === null) {
            return 'unsorted';
        }

        return $image->plan->id;
    }

    /**
     * @param  list<ContentPlanImage>  $images
     * @return array<string, mixed>
     */
    private function groupProps(ContentPlanImage $first, array $images): array
    {
        $plan = $first->plan;

        return [
            'key' => $this->groupKey($first),
            'sort_unsorted' => $plan === null ? 1 : 0,
            'brand' => (string) $plan?->brand?->name,
            'month' => $plan?->month->format('Y-m'),
            'images' => array_map(fn (ContentPlanImage $image): array => $this->imageProps($image), $images),
        ];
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
