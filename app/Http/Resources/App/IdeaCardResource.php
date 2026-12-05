<?php

declare(strict_types=1);

namespace App\Http\Resources\App;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin Idea
 */
class IdeaCardResource extends JsonResource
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
            'excerpt' => Str::substr((string) $this->body, 0, Idea::EXCERPT_LENGTH),
            'cover' => data_get($this->media, 0),
            'label_ids' => $this->labels->pluck('id')->values(),
            'approval_status' => $this->approval_status?->value,
            'approval_feedback' => $this->approval_feedback,
            'approval_edited' => (bool) $this->approval_edited,
            'posts' => $this->approval_post_group_id === null
                ? []
                : $this->approvalPosts->map(fn ($post): array => [
                    'id' => $post->id,
                    'status' => $post->status->value,
                    'scheduled_at' => $post->scheduled_at?->toIso8601String(),
                    'platform' => $post->platform?->value,
                    'channel' => $post->socialAccount?->accountDisplayName() ?? $post->platform_name,
                ])->values(),
        ];
    }
}
