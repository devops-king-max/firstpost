<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Rewrites one planned post after the boss's feedback; answers with the new fields as JSON.
 */
#[MaxTokens(4000)]
class ContentPlanItemReviser implements Agent
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context  the variables of the prompts.content_plan.revise view
     */
    public function __construct(public array $context) {}

    public function instructions(): string
    {
        return view('prompts.content_plan.revise', $this->context)->render();
    }
}
