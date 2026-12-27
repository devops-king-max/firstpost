<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AiImage\Size;
use App\Enums\AiImage\Status;
use App\Models\AiImage;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<AiImage>
 */
class AiImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'prompt' => fake()->sentence(),
            'size' => Size::Square,
            'status' => Status::Generating,
        ];
    }

    /** A finished image, with its PNG on the default disk. */
    public function ready(): static
    {
        return $this->state(function (): array {
            $disk = (string) config('filesystems.default');
            $path = 'medias/ai-images/'.Str::uuid()->toString().'.png';
            Storage::disk($disk)->put($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));

            return [
                'status' => Status::Ready,
                'svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="1080" height="1080"><rect width="10" height="10"/></svg>',
                'disk' => $disk,
                'path' => $path,
            ];
        });
    }

    public function failed(): static
    {
        return $this->state(['status' => Status::Failed]);
    }
}
