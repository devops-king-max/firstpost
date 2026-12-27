<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Enums\AiImage\Size;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Designs one social media image as an SVG, from scratch or by changing an earlier design.
 */
class ImageDesigner implements Agent
{
    use Promptable;

    public function __construct(
        public Size $size,
        public string $language,
        public ?string $baseSvg = null,
    ) {}

    public function maxTokens(): int
    {
        return 16_000;
    }

    public function instructions(): string
    {
        return view('prompts.ai_image.designer', [
            'width' => $this->size->width(),
            'height' => $this->size->height(),
            'language' => $this->language,
            'base_svg' => $this->baseSvg,
        ])->render();
    }
}
