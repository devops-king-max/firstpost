<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Turns a post that did well into one new idea for the content plan: same topic, new angle and wording,
 * returned in the JSON shape of the monthly planner.
 */
#[MaxTokens(4000)]
class TopPostRefresher implements Agent
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context  the variables of the prompts.content_plan.refresh view
     */
    public function __construct(public array $context) {}

    public function instructions(): string
    {
        return view('prompts.content_plan.refresh', $this->context)->render();
    }
}
