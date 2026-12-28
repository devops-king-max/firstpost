<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Models\AiImage;
use App\Models\ContentPlanItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Puts a finished AI image on a plan post, as a copy of its own, the same way an uploaded file is kept.
 */
class AttachAiImage
{
    /**
     * @return array{attached: array<string, int>, loose: list<string>, full: list<string>, duplicates: list<string>}
     */
    public static function execute(ContentPlanItem $item, AiImage $image): array
    {
        $contents = Storage::disk((string) $image->disk)->get((string) $image->path);

        if ($contents === null) {
            throw new RuntimeException("The file of AI image {$image->id} is missing.");
        }

        $file = (string) tempnam(sys_get_temp_dir(), 'ai-image-');

        try {
            File::put($file, $contents);

            return StoreContentPlanImages::execute(
                $item->plan,
                [new UploadedFile($file, "ai-{$image->id}.png", 'image/png', null, true)],
                [],
                $item,
            );
        } finally {
            File::delete($file);
        }
    }
}
