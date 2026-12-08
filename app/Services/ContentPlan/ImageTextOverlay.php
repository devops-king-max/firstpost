<?php

declare(strict_types=1);

namespace App\Services\ContentPlan;

use App\Dto\ContentPlan\GeneratedImage;
use App\Exceptions\ContentPlan\ContentPlanImageException;
use GdImage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Sets a content plan row's on-image text ("Gợi ý chữ trên ảnh") on top of a generated background.
 *
 * Image models garble Vietnamese diacritics, so the model draws a text-free scene and the text is
 * drawn here with Be Vietnam Pro (SIL OFL, resources/fonts/BeVietnamPro). The text is split on " · ":
 * the first part is the headline, the rest smaller lines under it. It sits at the bottom over a dark
 * gradient band, wraps by word and shrinks until it fits, inside safe margins. Output is a JPEG.
 */
class ImageTextOverlay
{
    public const string SEPARATOR = ' · ';

    private const int JPEG_QUALITY = 90;

    /** Safe margin on every side, as a share of the image width. */
    private const float MARGIN = 0.06;

    /** The tallest the text block may be, as a share of the image height. */
    private const float MAX_BLOCK_HEIGHT = 0.5;

    private const int MAX_HEADLINE_LINES = 3;

    /** Headline size, as a share of the image height: the first try and the smallest allowed. */
    private const float HEADLINE_START = 0.085;

    private const float HEADLINE_MIN = 0.035;

    /** A detail line's size relative to the headline, and its own floor (share of the height). */
    private const float DETAIL_RATIO = 0.5;

    private const float DETAIL_MIN = 0.026;

    /**
     * Line height as a multiple of the font's pixel size. Vietnamese stacks marks above and below
     * the letters, so lines need more room than Latin text.
     */
    private const float LINE_SPACING = 1.3;

    /** GD takes font sizes in points at 96 dpi: one point is 96/72 pixels. */
    private const float PIXELS_PER_POINT = 96 / 72;

    /** Extra room between the headline and the first detail line, as a share of the headline size. */
    private const float DETAIL_GAP = 0.35;

    /** The band's darkest opacity at its bottom edge, out of 127 (GD's alpha is 0 opaque, 127 clear). */
    private const int BAND_DARKEST_ALPHA = 30;

    public function apply(GeneratedImage $image, string $text): GeneratedImage
    {
        $parts = $this->parts($text);

        if ($parts->isEmpty()) {
            return $image;
        }

        $canvas = @imagecreatefromstring($image->content);

        if (! $canvas instanceof GdImage) {
            throw new ContentPlanImageException('The generated image could not be read to add its text.');
        }

        imagealphablending($canvas, true);
        imagesavealpha($canvas, false);

        $layout = $this->layout($parts, imagesx($canvas), imagesy($canvas));

        $this->drawBand($canvas, $layout['top']);
        $this->drawLines($canvas, $layout);

        ob_start();
        imagejpeg($canvas, null, self::JPEG_QUALITY);
        $content = (string) ob_get_clean();
        imagedestroy($canvas);

        return new GeneratedImage($content, 'image/jpeg');
    }

    public static function headlineFont(): string
    {
        return self::font('BeVietnamPro-Bold.ttf');
    }

    public static function detailFont(): string
    {
        return self::font('BeVietnamPro-SemiBold.ttf');
    }

    private static function font(string $file): string
    {
        $path = resource_path("fonts/BeVietnamPro/{$file}");

        if (! is_file($path)) {
            throw new ContentPlanImageException("The overlay font {$file} is missing.");
        }

        return $path;
    }

    /**
     * @return Collection<int, string>
     */
    private function parts(string $text): Collection
    {
        return Str::of($text)->explode(trim(self::SEPARATOR))
            ->map(fn (string $part): string => Str::squish($part))
            ->filter(fn (string $part): bool => filled($part))
            ->values();
    }

    /**
     * Finds the largest headline size whose block fits, then places the block at the bottom.
     *
     * @param  Collection<int, string>  $parts
     * @return array{top: int, left: int, lines: list<array{text: string, font: string, size: float, baseline: int, color: array{int, int, int}, gap: float}>}
     */
    private function layout(Collection $parts, int $width, int $height): array
    {
        $margin = (int) round($width * self::MARGIN);
        $maxWidth = $width - (2 * $margin);
        $size = $height * self::HEADLINE_START / self::PIXELS_PER_POINT;

        while (true) {
            $block = $this->block($parts, $size, $height, $maxWidth);

            if ($this->fits($block, $height) || $size <= $height * self::HEADLINE_MIN / self::PIXELS_PER_POINT) {
                break;
            }

            $size *= 0.92;
        }

        $baseline = $height - $margin;
        $lines = [];

        foreach (array_reverse($block['lines']) as $line) {
            $lines[] = [...$line, 'baseline' => (int) round($baseline)];
            $baseline -= $this->lineHeight($line['size']) + $line['gap'];
        }

        $top = (int) max(0, round($baseline - $margin));

        return ['top' => $top, 'left' => $margin, 'lines' => array_reverse($lines)];
    }

    /**
     * @param  array{lines: list<array{text: string, font: string, size: float, color: array{int, int, int}, gap: float}>, headline_lines: int, height: float}  $block
     */
    private function fits(array $block, int $height): bool
    {
        if ($block['headline_lines'] > self::MAX_HEADLINE_LINES) {
            return false;
        }

        return $block['height'] <= $height * self::MAX_BLOCK_HEIGHT;
    }

    /**
     * @param  Collection<int, string>  $parts
     * @return array{lines: list<array{text: string, font: string, size: float, color: array{int, int, int}, gap: float}>, headline_lines: int, height: float}
     */
    private function block(Collection $parts, float $headlineSize, int $height, int $maxWidth): array
    {
        $detailSize = max($headlineSize * self::DETAIL_RATIO, $height * self::DETAIL_MIN / self::PIXELS_PER_POINT);
        $headline = $this->wrap((string) $parts->first(), self::headlineFont(), $headlineSize, $maxWidth);
        $lines = array_map(fn (string $text): array => ['text' => $text, 'font' => self::headlineFont(), 'size' => $headlineSize, 'color' => [255, 255, 255], 'gap' => 0.0], $headline);
        $gap = $headlineSize * self::PIXELS_PER_POINT * self::DETAIL_GAP;

        foreach ($parts->slice(1) as $detail) {
            foreach ($this->wrap($detail, self::detailFont(), $detailSize, $maxWidth) as $text) {
                $lines[] = ['text' => $text, 'font' => self::detailFont(), 'size' => $detailSize, 'color' => [229, 231, 235], 'gap' => $gap];
                $gap = 0.0;
            }
        }

        $blockHeight = array_sum(array_map(fn (array $line): float => $this->lineHeight($line['size']) + $line['gap'], $lines));

        return ['lines' => $lines, 'headline_lines' => count($headline), 'height' => $blockHeight];
    }

    /**
     * Breaks text into lines no wider than the given width, word by word. A single word wider than the
     * width keeps its own line; the caller shrinks the size until it fits.
     *
     * @return list<string>
     */
    private function wrap(string $text, string $font, float $size, int $maxWidth): array
    {
        $lines = [];
        $current = '';

        foreach (explode(' ', $text) as $word) {
            $candidate = blank($current) ? $word : "{$current} {$word}";

            if (blank($current) || $this->textWidth($candidate, $font, $size) <= $maxWidth) {
                $current = $candidate;

                continue;
            }

            $lines[] = $current;
            $current = $word;
        }

        $lines[] = $current;

        return $lines;
    }

    private function lineHeight(float $size): float
    {
        return $size * self::PIXELS_PER_POINT * self::LINE_SPACING;
    }

    private function textWidth(string $text, string $font, float $size): int
    {
        $box = imagettfbbox($size, 0, $font, $text);

        return (int) abs($box[2] - $box[0]);
    }

    /**
     * A band from the block's top to the bottom edge, clear at its top and darkest at the bottom.
     */
    private function drawBand(GdImage $canvas, int $top): void
    {
        $width = imagesx($canvas);
        $height = imagesy($canvas);
        $span = max(1, $height - $top);

        for ($y = $top; $y < $height; $y++) {
            $progress = ($y - $top) / $span;
            $alpha = (int) round(127 - ((127 - self::BAND_DARKEST_ALPHA) * min(1, $progress * 2.5)));
            $color = imagecolorallocatealpha($canvas, 0, 0, 0, $alpha);
            imageline($canvas, 0, $y, $width - 1, $y, $color);
        }
    }

    /**
     * @param  array{top: int, left: int, lines: list<array{text: string, font: string, size: float, baseline: int, color: array{int, int, int}, gap: float}>}  $layout
     */
    private function drawLines(GdImage $canvas, array $layout): void
    {
        $shadow = imagecolorallocatealpha($canvas, 0, 0, 0, 60);

        foreach ($layout['lines'] as $line) {
            [$red, $green, $blue] = $line['color'];
            $color = imagecolorallocate($canvas, $red, $green, $blue);
            $offset = max(1, (int) round($line['size'] / 24));

            imagettftext($canvas, $line['size'], 0, $layout['left'] + $offset, $line['baseline'] + $offset, $shadow, $line['font'], $line['text']);
            imagettftext($canvas, $line['size'], 0, $layout['left'], $line['baseline'], $color, $line['font'], $line['text']);
        }
    }
}
