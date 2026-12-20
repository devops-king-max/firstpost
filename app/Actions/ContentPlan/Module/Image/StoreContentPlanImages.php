<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Keeps uploaded design images: on the post given, else on the post their name or folder names, else waiting to be attached.
 */
class StoreContentPlanImages
{
    public const int MAX_PER_POST = 30;

    /** Under the media folder, which the bucket serves publicly (Facebook fetches the images from there too). */
    public const string DIRECTORY = 'medias/content-plans';

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string|null>  $paths  where each file sat in the uploaded folder
     * @return array{attached: array<string, int>, loose: list<string>, full: list<string>}
     */
    public static function execute(ContentPlan $plan, array $files, array $paths = [], ?ContentPlanItem $item = null): array
    {
        $items = $plan->items()->get();
        $disk = (string) config('filesystems.default');
        $result = ['attached' => [], 'loose' => [], 'full' => []];
        $touched = [];

        foreach ($files as $index => $file) {
            $relative = self::relative($paths[$index] ?? null);
            $target = $item ?? ($relative !== null ? MatchImageToPost::find($relative, $items) : null);

            if ($target !== null && ! self::attachable($target)) {
                $target = null;
            }

            $name = Str::limit($file->getClientOriginalName(), 250, '');

            if ($target !== null && $target->images()->reorder()->count() >= self::MAX_PER_POST) {
                $result['full'][] = $name;

                continue;
            }

            $path = $file->storeAs(self::DIRECTORY.'/'.$plan->id, Str::uuid()->toString().'.'.self::extension($file), $disk);
            [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

            DB::transaction(function () use ($plan, $target, $disk, $path, $name, $relative, $file, $width, $height): void {
                Workspace::query()->whereKey($plan->workspace_id)->lockForUpdate()->first();

                ContentPlanImage::query()->create([
                    'workspace_id' => $plan->workspace_id,
                    'content_plan_id' => $plan->id,
                    'content_plan_item_id' => $target?->id,
                    'position' => self::nextPosition($plan->workspace_id, $target),
                    'disk' => $disk,
                    'path' => (string) $path,
                    'original_name' => $name,
                    'relative_path' => $relative,
                    'mime_type' => (string) $file->getMimeType(),
                    'size' => (int) $file->getSize(),
                    'width' => $width,
                    'height' => $height,
                ]);
            });

            if ($target === null) {
                $result['loose'][] = $relative ?? $name;
            } else {
                $result['attached'][$target->code] = ($result['attached'][$target->code] ?? 0) + 1;
                $touched[$target->id] = $target;
            }
        }

        self::finish($touched);

        return $result;
    }

    /**
     * Uploads from the image library: no plan is chosen, so each file is matched across the workspace's posts.
     *
     * @param  list<UploadedFile>  $files
     * @param  list<string|null>  $paths  where each file sat in the uploaded folder
     * @return array{attached: list<array{item_id: string, brand: string, code: string, month: string, at: string, count: int}>, loose: list<string>, full: list<string>}
     */
    public static function executeInLibrary(Workspace $workspace, array $files, array $paths = []): array
    {
        $items = self::workspaceItems($workspace);
        $prefixes = MatchImageToPost::brandPrefixes($workspace->id);
        $disk = (string) config('filesystems.default');
        $result = ['attached' => [], 'loose' => [], 'full' => []];
        $touched = [];

        foreach ($files as $index => $file) {
            $relative = self::relative($paths[$index] ?? null);
            $name = Str::limit($file->getClientOriginalName(), 250, '');
            $target = MatchImageToPost::findInWorkspace($name, $relative, $items, $prefixes);

            if ($target !== null && ! self::attachable($target)) {
                $target = null;
            }

            if ($target !== null && $target->images()->reorder()->count() >= self::MAX_PER_POST) {
                $result['full'][] = $name;

                continue;
            }

            $path = $file->storeAs(self::DIRECTORY.'/'.$workspace->id, Str::uuid()->toString().'.'.self::extension($file), $disk);
            [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

            DB::transaction(function () use ($workspace, $target, $disk, $path, $name, $relative, $file, $width, $height): void {
                Workspace::query()->whereKey($workspace->id)->lockForUpdate()->first();

                ContentPlanImage::query()->create([
                    'workspace_id' => $workspace->id,
                    'content_plan_id' => $target?->content_plan_id,
                    'content_plan_item_id' => $target?->id,
                    'position' => self::nextPosition($workspace->id, $target),
                    'disk' => $disk,
                    'path' => (string) $path,
                    'original_name' => $name,
                    'relative_path' => $relative,
                    'mime_type' => (string) $file->getMimeType(),
                    'size' => (int) $file->getSize(),
                    'width' => $width,
                    'height' => $height,
                ]);
            });

            if ($target === null) {
                $result['loose'][] = $relative ?? $name;

                continue;
            }

            self::rememberPrefix($prefixes, $target, $name);
            $touched[$target->id] = $target;
            $result['attached'] = self::count($result['attached'], $target);
        }

        self::finish($touched);

        return $result;
    }

    /**
     * Runs the matcher again over the images still waiting, e.g. after the plan's posts got their dates or a post of
     * another brand received the images that told the two brands apart.
     *
     * @return array{attached: list<array{item_id: string, brand: string, code: string, month: string, at: string, count: int}>, loose: list<string>, full: list<string>}
     */
    public static function rematch(Workspace $workspace): array
    {
        $items = self::workspaceItems($workspace);
        $prefixes = MatchImageToPost::brandPrefixes($workspace->id);
        $result = ['attached' => [], 'loose' => [], 'full' => []];
        $touched = [];

        $waiting = ContentPlanImage::query()
            ->where('workspace_id', $workspace->id)
            ->whereNull('content_plan_item_id')
            ->orderBy('relative_path')
            ->orderBy('original_name')
            ->get();

        foreach ($waiting as $image) {
            $target = MatchImageToPost::findInWorkspace($image->original_name, $image->relative_path, $items, $prefixes);

            if ($target === null || ! self::attachable($target) || $target->images()->reorder()->count() >= self::MAX_PER_POST) {
                $result['loose'][] = $image->relative_path ?? $image->original_name;

                continue;
            }

            DB::transaction(function () use ($image, $target, $workspace): void {
                Workspace::query()->whereKey($workspace->id)->lockForUpdate()->first();
                $image->update([
                    'content_plan_id' => $target->content_plan_id,
                    'content_plan_item_id' => $target->id,
                    'position' => self::nextPosition($workspace->id, $target),
                ]);
            });

            self::rememberPrefix($prefixes, $target, $image->original_name);
            $touched[$target->id] = $target;
            $result['attached'] = self::count($result['attached'], $target);
        }

        self::finish($touched);

        return $result;
    }

    /**
     * Moves an image to a post (at the end), or back to the images waiting to be attached.
     */
    public static function move(ContentPlanImage $image, ?ContentPlanItem $target): void
    {
        $from = $image->item;

        DB::transaction(function () use ($image, $target): void {
            Workspace::query()->whereKey($image->workspace_id)->lockForUpdate()->first();
            $image->update([
                'content_plan_id' => $target?->content_plan_id ?? $image->content_plan_id,
                'content_plan_item_id' => $target?->id,
                'position' => self::nextPosition($image->workspace_id, $target),
            ]);
        });

        $from?->refresh()->syncProgress();
        $target?->refresh()->syncProgress();

        if ($target !== null) {
            self::sortBySlides($target);
        }
    }

    /**
     * Images can be added or changed until the post is published.
     */
    public static function attachable(ContentPlanItem $item): bool
    {
        return $item->status !== ItemStatus::Published;
    }

    /**
     * @param  list<string>  $ids  the post's images in their new order
     */
    public static function order(ContentPlanItem $item, array $ids): void
    {
        DB::transaction(function () use ($item, $ids): void {
            $known = $item->images()->pluck('id')->all();
            $ordered = array_values(array_unique([...array_intersect($ids, $known), ...$known]));

            foreach ($ordered as $position => $id) {
                ContentPlanImage::query()->whereKey($id)->update(['position' => $position + 1]);
            }
        });
    }

    /**
     * Carousel slides ("…_slide-1", "…_slide-2") take the positions of the post's slides in slide-number order; images
     * without a slide number stay where they are.
     */
    public static function sortBySlides(ContentPlanItem $item): void
    {
        $images = $item->images()->reorder()->orderBy('position')->orderBy('created_at')->get()->values();
        $slides = $images->map(fn (ContentPlanImage $image): ?int => ParseImageFileName::parse($image->original_name)['slide'] ?? null);
        $slots = $slides->filter(fn (?int $slide): bool => $slide !== null)->keys()->all();

        if (count($slots) < 2) {
            return;
        }

        $ordered = $images->all();
        $sorted = collect($slots)->map(fn (int $slot): ContentPlanImage => $images[$slot])->sortBy(fn (ContentPlanImage $image): int => ParseImageFileName::parse($image->original_name)['slide'] ?? 0)->values();

        foreach ($slots as $at => $slot) {
            $ordered[$slot] = $sorted[$at];
        }

        DB::transaction(function () use ($ordered): void {
            foreach ($ordered as $position => $image) {
                ContentPlanImage::query()->whereKey($image->id)->update(['position' => $position + 1]);
            }
        });
    }

    /**
     * @return Collection<int, ContentPlanItem>
     */
    private static function workspaceItems(Workspace $workspace): Collection
    {
        return ContentPlanItem::query()
            ->whereHas('plan', fn ($query) => $query->where('workspace_id', $workspace->id))
            ->with('plan.brand')
            ->get();
    }

    /**
     * @param  array<string, list<string>>  $prefixes
     */
    private static function rememberPrefix(array &$prefixes, ContentPlanItem $target, string $name): void
    {
        $prefix = ParseImageFileName::parse($name)['prefix'] ?? null;

        if ($prefix !== null) {
            $prefixes[$target->plan->brand_profile_id][] = $prefix;
        }
    }

    /**
     * @param  list<array{item_id: string, brand: string, code: string, month: string, at: string, count: int}>  $attached
     * @return list<array{item_id: string, brand: string, code: string, month: string, at: string, count: int}>
     */
    private static function count(array $attached, ContentPlanItem $target): array
    {
        foreach ($attached as $index => $row) {
            if ($row['item_id'] === $target->id) {
                $attached[$index]['count']++;

                return $attached;
            }
        }

        $attached[] = [
            'item_id' => $target->id,
            'brand' => (string) $target->plan->brand?->name,
            'code' => $target->code,
            'month' => $target->plan->month->format('Y-m'),
            'at' => (string) $target->publish_at?->setTimezone($target->plan->brand?->tz() ?? 'Asia/Ho_Chi_Minh')->format('Y-m-d H:i'),
            'count' => 1,
        ];

        return $attached;
    }

    /**
     * @param  array<string, ContentPlanItem>  $touched
     */
    private static function finish(array $touched): void
    {
        foreach ($touched as $post) {
            self::sortBySlides($post);
            $post->refresh()->syncProgress();
        }
    }

    private static function nextPosition(string $workspaceId, ?ContentPlanItem $item): int
    {
        return (int) ContentPlanImage::query()
            ->where('workspace_id', $workspaceId)
            ->where('content_plan_item_id', $item?->id)
            ->max('position') + 1;
    }

    private static function relative(?string $path): ?string
    {
        $path = trim(str_replace('\\', '/', (string) $path), '/ ');

        return $path === '' ? null : Str::limit($path, 1000, '');
    }

    private static function extension(UploadedFile $file): string
    {
        return match ($file->getMimeType()) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };
    }
}
