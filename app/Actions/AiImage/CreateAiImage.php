<?php

declare(strict_types=1);

namespace App\Actions\AiImage;

use App\Enums\AiImage\Size;
use App\Enums\AiImage\Status;
use App\Jobs\AiImage\GenerateAiImage;
use App\Models\AiImage;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Str;

/**
 * Asks for a new image, or for a change to a finished one. A change becomes an image of its own, so the first one stays.
 */
class CreateAiImage
{
    /**
     * @param  array{prompt: string, size?: string|null}  $data
     */
    public static function execute(Workspace $workspace, User $user, array $data, ?AiImage $source = null): AiImage
    {
        $image = AiImage::query()->create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'prompt' => Str::trim((string) data_get($data, 'prompt')),
            'size' => $source->size ?? Size::from((string) data_get($data, 'size')),
            'status' => Status::Generating,
            'base_svg' => $source?->svg,
        ]);

        GenerateAiImage::dispatch($image);

        return $image;
    }
}
