<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Keeps uploaded design images: on the post given, else on the post their folder names, else waiting to be attached.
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
                ContentPlan::query()->whereKey($plan->id)->lockForUpdate()->first();

                ContentPlanImage::query()->create([
                    'content_plan_id' => $plan->id,
                    'content_plan_item_id' => $target?->id,
                    'position' => self::nextPosition($plan, $target),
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

        foreach ($touched as $post) {
            $post->refresh()->syncProgress();
        }

        return $result;
    }

    /**
     * Moves an image to a post (at the end), or back to the images waiting to be attached.
     */
    public static function move(ContentPlanImage $image, ?ContentPlanItem $target): void
    {
        $from = $image->item;

        DB::transaction(function () use ($image, $target): void {
            ContentPlan::query()->whereKey($image->content_plan_id)->lockForUpdate()->first();
            $image->update(['content_plan_item_id' => $target?->id, 'position' => self::nextPosition($image->plan, $target)]);
        });

        $from?->refresh()->syncProgress();
        $target?->refresh()->syncProgress();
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

    private static function nextPosition(ContentPlan $plan, ?ContentPlanItem $item): int
    {
        return (int) ContentPlanImage::query()
            ->where('content_plan_id', $plan->id)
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
