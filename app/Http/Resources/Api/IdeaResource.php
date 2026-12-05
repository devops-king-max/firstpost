<?php

declare(strict_types=1);

namespace App\Http\Resources\Api;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Idea
 */
class IdeaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'idea_stage_id' => $this->idea_stage_id,
            'title' => $this->title,
            'body' => $this->body,
            'position' => $this->position,
            'media' => $this->media ?? [],
            'labels' => LabelResource::collection($this->whenLoaded('labels')),
            'approval_status' => $this->approval_status?->value,
            'approval_feedback' => $this->approval_feedback,
            'posts' => $this->approval_post_group_id === null
                ? []
                : $this->approvalPosts->map(fn ($post): array => [
                    'id' => $post->id,
                    'channel' => $post->socialAccount?->accountDisplayName() ?? $post->platform_name,
                    'social_account_id' => $post->social_account_id,
                    'status' => $post->status->value,
                    'scheduled_at' => $post->scheduled_at?->toIso8601String(),
                ])->values(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
