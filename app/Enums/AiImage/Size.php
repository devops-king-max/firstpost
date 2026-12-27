<?php

declare(strict_types=1);

namespace App\Enums\AiImage;

/**
 * The canvas an image is drawn on, in the shapes social networks show.
 */
enum Size: string
{
    case Square = 'square';
    case Portrait = 'portrait';
    case Story = 'story';
    case Landscape = 'landscape';

    public function width(): int
    {
        return match ($this) {
            self::Square, self::Portrait, self::Story => 1080,
            self::Landscape => 1600,
        };
    }

    public function height(): int
    {
        return match ($this) {
            self::Square => 1080,
            self::Portrait => 1350,
            self::Story => 1920,
            self::Landscape => 900,
        };
    }

    /** @return list<array{value: string, width: int, height: int}> */
    public static function options(): array
    {
        return array_map(fn (self $size): array => [
            'value' => $size->value,
            'width' => $size->width(),
            'height' => $size->height(),
        ], self::cases());
    }
}
