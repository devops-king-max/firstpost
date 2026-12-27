<?php

declare(strict_types=1);

namespace App\Actions\AiImage;

use App\Enums\AiImage\Status;
use App\Jobs\AiImage\GenerateAiImage;
use App\Models\AiImage;

class RetryAiImage
{
    /**
     * Only a failed image starts again, and only once however often the button is clicked.
     */
    public static function execute(AiImage $image): void
    {
        $restarted = AiImage::query()
            ->whereKey($image->id)
            ->where('status', Status::Failed)
            ->update(['status' => Status::Generating]);

        if ($restarted === 1) {
            GenerateAiImage::dispatch($image->refresh());
        }
    }
}
