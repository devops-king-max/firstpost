<?php

declare(strict_types=1);

namespace App\Actions\AiImage;

use App\Models\AiImage;
use App\Models\Media;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Copies a finished image to a temporary upload, which the post that uses it then owns. The image itself stays.
 */
class CopyAiImageToUploads
{
    public static function execute(Workspace $workspace, AiImage $image): Media
    {
        $contents = Storage::disk((string) $image->disk)->get((string) $image->path);

        if ($contents === null) {
            throw new RuntimeException("The file of AI image {$image->id} is missing.");
        }

        $file = (string) tempnam(sys_get_temp_dir(), 'ai-image-');

        try {
            File::put($file, $contents);

            return DB::transaction(function () use ($workspace, $image, $file): Media {
                $name = Str::slug(Str::limit($image->prompt, 40, '')) ?: 'image';
                $media = $workspace->addMediaFromPath($file, "{$name}.png", Media::COLLECTION_UPLOADS, mimeType: 'image/png');
                $media->issueUploadToken();

                return $media;
            });
        } finally {
            File::delete($file);
        }
    }
}
