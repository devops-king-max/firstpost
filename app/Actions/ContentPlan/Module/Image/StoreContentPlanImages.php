<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Actions\ContentPlan\Module\Publish\PostForContentPlanItem;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
     * @return array{attached: array<string, int>, loose: list<string>, full: list<string>, duplicates: list<string>}
     */
    public static function execute(ContentPlan $plan, array $files, array $paths = [], ?ContentPlanItem $item = null): array
    {
        $items = $plan->items()->get();
        $disk = (string) config('filesystems.default');
        $result = ['attached' => [], 'loose' => [], 'full' => [], 'duplicates' => []];
        $touched = [];
        $taken = self::takenNames($plan->workspace_id);

        foreach ($files as $index => $file) {
            $relative = self::relative($paths[$index] ?? null);
            $name = Str::limit($file->getClientOriginalName(), 250, '');
            $target = $item ?? ($relative !== null ? MatchImageToPost::find($relative, $items) : null);

            if ($target !== null && ! self::attachable($target)) {
                $target = null;
            }

            if (! self::claimName($taken, $name, $target)) {
                $result['duplicates'][] = $name;

                continue;
            }

            if ($target !== null && $target->images()->reorder()->count() >= self::MAX_PER_POST) {
                $result['full'][] = $name;

                continue;
            }

            $path = $file->storeAs(self::DIRECTORY.'/'.$plan->id, Str::uuid()->toString().'.'.self::extension($file), $disk);
            [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

            $stored = DB::transaction(function () use ($plan, $target, $disk, $path, $name, $relative, $file, $width, $height): string {
                Workspace::query()->whereKey($plan->workspace_id)->lockForUpdate()->first();

                if (self::nameExists($plan->workspace_id, $name, $target)) {
                    return 'duplicate';
                }

                if (self::isFull($target)) {
                    return 'full';
                }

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

                return 'stored';
            });

            if ($stored !== 'stored') {
                Storage::disk($disk)->delete((string) $path);
                $result[$stored === 'full' ? 'full' : 'duplicates'][] = $name;

                continue;
            }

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
     * @return array{attached: list<array{item_id: string, brand: string, code: string, month: string, at: string, count: int}>, loose: list<string>, full: list<string>, duplicates: list<string>}
     */
    public static function executeInLibrary(Workspace $workspace, array $files, array $paths = []): array
    {
        $items = self::workspaceItems($workspace);
        $prefixes = MatchImageToPost::brandPrefixes($workspace->id);
        $disk = (string) config('filesystems.default');
        $result = ['attached' => [], 'loose' => [], 'full' => [], 'duplicates' => []];
        $touched = [];
        $taken = self::takenNames($workspace->id);

        foreach ($files as $index => $file) {
            $relative = self::relative($paths[$index] ?? null);
            $name = Str::limit($file->getClientOriginalName(), 250, '');
            $target = MatchImageToPost::findInWorkspace($name, $relative, $items, $prefixes);

            if ($target !== null && ! self::attachable($target)) {
                $target = null;
            }

            if (! self::claimName($taken, $name, $target)) {
                $result['duplicates'][] = $name;

                continue;
            }

            if ($target !== null && $target->images()->reorder()->count() >= self::MAX_PER_POST) {
                $result['full'][] = $name;

                continue;
            }

            $path = $file->storeAs(self::DIRECTORY.'/'.$workspace->id, Str::uuid()->toString().'.'.self::extension($file), $disk);
            [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

            $stored = DB::transaction(function () use ($workspace, $target, $disk, $path, $name, $relative, $file, $width, $height): string {
                Workspace::query()->whereKey($workspace->id)->lockForUpdate()->first();

                if (self::nameExists($workspace->id, $name, $target)) {
                    return 'duplicate';
                }

                if (self::isFull($target)) {
                    return 'full';
                }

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

                return 'stored';
            });

            if ($stored !== 'stored') {
                Storage::disk($disk)->delete((string) $path);
                $result[$stored === 'full' ? 'full' : 'duplicates'][] = $name;

                continue;
            }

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
     * What makes an image name "the same": a name in the library format is used once per workspace, whatever its case;
     * any other name ("banner.png" in a folder per post) only collides with the same name on the same post, or among the
     * images still waiting.
     */
    private static function nameKey(string $name, ?ContentPlanItem $target): string
    {
        $lower = Str::lower($name);

        if (ParseImageFileName::parse($name) !== null) {
            return "library:{$lower}";
        }

        return 'post:'.($target?->id ?? 'waiting').":{$lower}";
    }

    /**
     * The keys of the workspace's images.
     *
     * @return array<string, true>
     */
    private static function takenNames(string $workspaceId): array
    {
        $taken = [];

        ContentPlanImage::query()
            ->where('workspace_id', $workspaceId)
            ->get(['original_name', 'content_plan_item_id'])
            ->each(function (ContentPlanImage $image) use (&$taken): void {
                $lower = Str::lower($image->original_name);
                $key = ParseImageFileName::parse($image->original_name) !== null
                    ? "library:{$lower}"
                    : 'post:'.($image->content_plan_item_id ?? 'waiting').":{$lower}";

                $taken[$key] = true;
            });

        return $taken;
    }

    /**
     * Takes the name for this upload, or answers false when an image of the workspace or an earlier file of the
     * same upload already has it.
     *
     * @param  array<string, true>  $taken
     */
    private static function claimName(array &$taken, string $name, ?ContentPlanItem $target): bool
    {
        $key = self::nameKey($name, $target);

        if (isset($taken[$key])) {
            return false;
        }

        $taken[$key] = true;

        return true;
    }

    /**
     * Read under the workspace lock, so two uploads of the same file at once keep only one. Compared lowercased in the
     * database, since PostgreSQL compares case-sensitively.
     */
    private static function nameExists(string $workspaceId, string $name, ?ContentPlanItem $target): bool
    {
        $query = ContentPlanImage::query()
            ->where('workspace_id', $workspaceId)
            ->whereRaw('LOWER(original_name) = ?', [Str::lower($name)]);

        if (ParseImageFileName::parse($name) !== null) {
            return $query->exists();
        }

        if ($target === null) {
            return $query->whereNull('content_plan_item_id')->exists();
        }

        return $query->where('content_plan_item_id', $target->id)->exists();
    }

    /**
     * Counted under the workspace lock, so two uploads at once cannot both take the last place.
     */
    private static function isFull(?ContentPlanItem $target): bool
    {
        if ($target === null) {
            return false;
        }

        return ContentPlanImage::query()->where('content_plan_item_id', $target->id)->count() >= self::MAX_PER_POST;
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

            $placed = DB::transaction(function () use ($image, $target, $workspace): bool {
                Workspace::query()->whereKey($workspace->id)->lockForUpdate()->first();

                if (self::isFull($target)) {
                    return false;
                }

                $image->update([
                    'content_plan_id' => $target->content_plan_id,
                    'content_plan_item_id' => $target->id,
                    'position' => self::nextPosition($workspace->id, $target),
                ]);

                return true;
            });

            if (! $placed) {
                $result['loose'][] = $image->relative_path ?? $image->original_name;

                continue;
            }

            self::rememberPrefix($prefixes, $target, $image->original_name);
            $touched[$target->id] = $target;
            $result['attached'] = self::count($result['attached'], $target);
        }

        self::finish($touched);

        return $result;
    }

    /**
     * Moves an image to a post (at the end), or back to the images waiting to be attached. False when the post turned
     * out to be full once the workspace was locked.
     */
    public static function move(ContentPlanImage $image, ?ContentPlanItem $target): bool
    {
        $from = $image->item;

        $moved = DB::transaction(function () use ($image, $target): bool {
            Workspace::query()->whereKey($image->workspace_id)->lockForUpdate()->first();

            $alreadyThere = $target !== null && $image->content_plan_item_id === $target->id;

            if (! $alreadyThere && self::isFull($target)) {
                return false;
            }

            $image->update([
                'content_plan_id' => $target?->content_plan_id ?? $image->content_plan_id,
                'content_plan_item_id' => $target?->id,
                'position' => self::nextPosition($image->workspace_id, $target),
            ]);

            return true;
        });

        if (! $moved) {
            return false;
        }

        $from?->refresh()->syncProgress();
        $target?->refresh()->syncProgress();

        if ($target !== null) {
            self::sortBySlides($target);
        }

        if ($from !== null) {
            PostForContentPlanItem::refreshUnsent($from->refresh());
        }

        if ($target !== null) {
            PostForContentPlanItem::refreshUnsent($target->refresh());
        }

        return true;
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

        PostForContentPlanItem::refreshUnsent($item->refresh());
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
            PostForContentPlanItem::refreshUnsent($post->refresh());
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
