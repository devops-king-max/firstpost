<?php

declare(strict_types=1);

namespace App\Http\Resources\App;

use App\Models\AiImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiImage
 */
class AiImageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'prompt' => $this->prompt,
            'status' => $this->status->value,
            'width' => $this->size->width(),
            'height' => $this->size->height(),
            'url' => $this->url(),
            'can_delete' => $this->resource->isDeletableBy($request->user()),
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
