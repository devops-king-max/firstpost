<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;

/**
 * Attaches the images picked in the library to one post, or detaches them. Same rules as moving a single image: the images of a
 * published post stay as they went out, and a post holds at most StoreContentPlanImages::MAX_PER_POST images.
 */
class MoveLibraryImages
{
    /**
     * @param  list<string>  $ids
     * @return array{moved: int, skipped_full: int, skipped_locked: int}
     */
    public static function execute(Workspace $workspace, array $ids, ?ContentPlanItem $target): array
    {
        $images = ContentPlanImage::query()
            ->where('workspace_id', $workspace->id)
            ->whereKey($ids)
            ->with('item')
            ->orderBy('position')
            ->orderBy('created_at')
            ->get();

        $result = ['moved' => 0, 'skipped_full' => 0, 'skipped_locked' => 0];
        $room = null;

        if ($target !== null) {
            $room = StoreContentPlanImages::MAX_PER_POST - $target->images()->reorder()->count();
        }

        foreach ($images as $image) {
            if ($image->item !== null && ! StoreContentPlanImages::attachable($image->item)) {
                $result['skipped_locked']++;

                continue;
            }

            if ($target !== null && $image->content_plan_item_id === $target->id) {
                continue;
            }

            if ($room !== null && $room <= 0) {
                $result['skipped_full']++;

                continue;
            }

            if (! StoreContentPlanImages::move($image, $target)) {
                $result['skipped_full']++;
                $room = 0;

                continue;
            }

            $result['moved']++;

            if ($room !== null) {
                $room--;
            }
        }

        return $result;
    }
}
