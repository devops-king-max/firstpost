<?php

declare(strict_types=1);

namespace App\Dto\ContentPlan;

/**
 * The bytes of an image drawn for a content plan idea, and their MIME type.
 */
class GeneratedImage
{
    public function __construct(
        public readonly string $content,
        public readonly string $mime,
    ) {}

    public function extension(): string
    {
        return match ($this->mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        };
    }
}
