<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Turns one content plan row into a short, concrete English scene for the image model, which follows
 * short English prompts far better than a Vietnamese brief.
 */
class ContentPlanImageSceneWriter implements Agent
{
    use Promptable;

    /**
     * @param  array<string, string>  $brief  Labelled brief fields (pillar, angle, hook, caption points, why now, notes).
     */
    public function __construct(
        public string $brandName,
        public ?string $brandContext,
        public array $brief,
        public ?string $feedback = null,
    ) {}

    /**
     * One paragraph of about 60 words.
     */
    public function maxTokens(): int
    {
        return 300;
    }

    public function instructions(): string
    {
        return view('prompts.content_plan.image_scene', [
            'brand_name' => $this->brandName,
            'brand_context' => filled($this->brandContext) ? trim($this->brandContext) : null,
            'brief' => $this->brief,
            'feedback' => $this->feedback,
        ])->render();
    }
}
