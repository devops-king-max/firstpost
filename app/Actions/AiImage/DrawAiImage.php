<?php

declare(strict_types=1);

namespace App\Actions\AiImage;

use App\Ai\Agents\ImageDesigner;
use App\Enums\AiImage\Status;
use App\Enums\User\Locale;
use App\Models\AiImage;
use App\Services\AiImage\SvgRenderer;
use App\Services\AiImage\SvgSanitizer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Has the AI design the image, checks the drawing, renders it and stores the PNG.
 */
class DrawAiImage
{
    /** Under the media folder, which the bucket serves publicly. */
    public const string DIRECTORY = 'medias/ai-images';

    public const int AI_TIMEOUT_SECONDS = 170;

    public function __construct(
        private SvgSanitizer $sanitizer,
        private SvgRenderer $renderer,
    ) {}

    public function execute(AiImage $image): void
    {
        if ($image->status !== Status::Generating) {
            return;
        }

        $locale = $image->user->locale ?? Locale::DEFAULT;

        $response = (new ImageDesigner($image->size, $locale->promptLanguage(), $image->base_svg))->prompt(
            $image->prompt,
            provider: 'image_studio',
            model: (string) config('trypost.image_studio.model'),
            timeout: self::AI_TIMEOUT_SECONDS,
        );

        $svg = $this->sanitizer->clean((string) $response, $image->size);
        $disk = (string) config('filesystems.default');
        $path = self::DIRECTORY."/{$image->workspace_id}/".Str::uuid()->toString().'.png';

        Storage::disk($disk)->put($path, $this->renderer->png($svg, $image->size));

        $kept = AiImage::query()
            ->whereKey($image->id)
            ->where('status', Status::Generating)
            ->update(['status' => Status::Ready, 'svg' => $svg, 'disk' => $disk, 'path' => $path]);

        // Deleted while it was being drawn: nothing points at the file any more.
        if ($kept === 0) {
            Storage::disk($disk)->delete($path);
        }
    }
}
