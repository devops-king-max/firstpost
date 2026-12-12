<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Writes the finished Facebook caption of one post of the content plan, in the brand's fixed layout; answers with the caption and hashtags as JSON.
 */
#[MaxTokens(4000)]
class PlanPostCaptionWriter implements Agent
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context  the variables of the prompts.content_plan.post_caption view
     */
    public function __construct(public array $context) {}

    public function instructions(): string
    {
        return view('prompts.content_plan.post_caption', $this->context)->render();
    }
}
