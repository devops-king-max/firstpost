<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Enums\Analytics\AdvisorChart;
use App\Enums\User\Locale;
use App\Support\Analytics\AdvisorReply;
use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Reads the performance numbers of the Pages being viewed and answers questions about them:
 * what went well, what needs attention and what content to make next.
 */
#[MaxTokens(2000)]
class PerformanceAdvisor implements Agent
{
    use Promptable;

    public function __construct(public string $context, public Locale $locale) {}

    public function instructions(): string
    {
        return view('prompts.performance.advisor', [
            'context' => $this->context,
            'charts' => AdvisorChart::cases(),
            'suggestion' => __('performance.chat.suggestion', locale: $this->locale->value),
            'maxCharts' => AdvisorReply::MAX_CHARTS,
            'language' => $this->locale->promptLanguage(),
        ])->render();
    }
}
