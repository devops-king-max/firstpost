<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Enums\User\Locale;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Writes a Facebook Page caption from one content plan row, never inventing facts the brief lacks.
 */
class ContentPlanCaptionWriter implements Agent
{
    use Promptable;

    /**
     * @param  array<string, string>  $brief  Labelled brief fields (pillar, angle, hook, caption points, CTA, why now, notes).
     */
    public function __construct(
        public array $brief,
        public string $channelName,
        public Locale $locale,
        public int $hardMaxChars,
        public ?string $writingGuide = null,
        public ?string $previousCaption = null,
        public ?string $feedback = null,
    ) {}

    /**
     * A caption is a few hundred words; the cap also keeps prompt plus answer inside
     * Llama 3.3's 24k-token window on Cloudflare Workers AI.
     */
    public function maxTokens(): int
    {
        return 4_000;
    }

    public function instructions(): string
    {
        return view('prompts.content_plan.caption', [
            'brief' => $this->brief,
            'channel_name' => $this->channelName,
            'language' => $this->locale->promptLanguage(),
            'hard_max_chars' => $this->hardMaxChars,
            'writing_guide' => filled($this->writingGuide) ? trim($this->writingGuide) : null,
            'previous_caption' => $this->previousCaption,
            'feedback' => $this->feedback,
        ])->render();
    }
}
