<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Image;

use App\Models\ContentPlanItem;
use Illuminate\Support\Str;

/**
 * What the AI image designer is told about a plan post: the words meant for the image first, then the caption.
 */
class BuildAiImagePrompt
{
    private const int MAX_LENGTH = 2000;

    /** Empty when the post has nothing written yet. */
    public static function execute(ContentPlanItem $item): string
    {
        $parts = array_filter([
            'Text on the image' => $item->image_text,
            'Headline' => $item->hook,
            'Caption, for context only' => $item->caption,
        ], fn (?string $value): bool => filled($value));

        if ($parts === []) {
            return '';
        }

        $lines = ['Design the image of this social media post.'];

        if (filled($brand = $item->plan->brand?->name)) {
            $lines[] = "Brand: {$brand}";
        }

        foreach ($parts as $label => $value) {
            $lines[] = "{$label}: {$value}";
        }

        return Str::limit(implode("\n", $lines), self::MAX_LENGTH, '');
    }
}
