<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Enums\Ai\PostAssistantMode;
use App\Enums\SocialAccount\Platform;
use App\Enums\User\Locale;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

class PostWritingAssistant implements Agent
{
    use Promptable;

    public function __construct(
        public PostAssistantMode $mode,
        public string $currentContent,
        public Locale $locale,
        public ?Platform $platform = null,
        public ?string $previousContent = null,
        public ?int $hardMaxChars = null,
        /** The workspace's own writing guide (voice, structure, sample posts), sent with every request. */
        public ?string $writingGuide = null,
        /** Current Claude models reject sampling parameters, so a request sent straight to Anthropic leaves them out. */
        public bool $allowsSampling = true,
    ) {}

    public function temperature(): ?float
    {
        return $this->allowsSampling ? 0.7 : null;
    }

    /** A post plus the model's thinking fits easily; a smaller ceiling keeps a non-streamed request quick. */
    public function maxTokens(): int
    {
        return 16_000;
    }

    public function instructions(): string
    {
        return view('prompts.post_content.assistant', [
            'mode' => $this->mode->value,
            'writes_new_text' => $this->mode->requiresPrompt(),
            'language' => $this->locale->promptLanguage(),
            'current_content' => $this->currentContent,
            'previous_content' => $this->previousContent,
            'platform' => $this->platform?->value,
            'platform_label' => $this->platform?->label(),
            'hard_max_chars' => $this->hardMaxChars ?? $this->platform?->maxContentLength(),
            'target_chars' => $this->platform?->recommendedAiContentLength(),
            'writing_guide' => filled($this->writingGuide) ? trim($this->writingGuide) : null,
        ])->render();
    }
}
