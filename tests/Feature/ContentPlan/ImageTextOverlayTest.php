<?php

declare(strict_types=1);

use App\Dto\ContentPlan\GeneratedImage;
use App\Exceptions\ContentPlan\ContentPlanImageException;
use App\Services\ContentPlan\ImageTextOverlay;

/**
 * A plain grey JPEG of the given size: no pixel is near white and none is near black.
 */
function overlayBackground(int $width = 1024, int $height = 1024): GeneratedImage
{
    $canvas = imagecreatetruecolor($width, $height);
    imagefill($canvas, 0, 0, imagecolorallocate($canvas, 120, 120, 120));

    ob_start();
    imagejpeg($canvas, null, 95);

    return new GeneratedImage((string) ob_get_clean(), 'image/jpeg');
}

/**
 * @return array{white: int, darkest: int}
 */
function overlayRegionStats(GeneratedImage $image, int $fromY, int $toY): array
{
    $canvas = imagecreatefromstring($image->content);
    $white = 0;
    $darkest = 255;

    for ($y = $fromY; $y < $toY; $y += 2) {
        for ($x = 0; $x < imagesx($canvas); $x += 2) {
            $rgb = imagecolorat($canvas, $x, $y);
            $brightness = intdiv((($rgb >> 16) & 0xFF) + (($rgb >> 8) & 0xFF) + ($rgb & 0xFF), 3);
            $white += $brightness > 230 ? 1 : 0;
            $darkest = min($darkest, $brightness);
        }
    }

    return ['white' => $white, 'darkest' => $darkest];
}

/**
 * The mean brightness of a horizontal strip, from 0 (black) to 255 (white).
 */
function overlayAverageBrightness(GeneratedImage $image, int $fromY, int $toY): float
{
    $canvas = imagecreatefromstring($image->content);
    $sum = 0;
    $count = 0;

    for ($y = $fromY; $y < $toY; $y++) {
        for ($x = 0; $x < imagesx($canvas); $x += 4) {
            $rgb = imagecolorat($canvas, $x, $y);
            $sum += intdiv((($rgb >> 16) & 0xFF) + (($rgb >> 8) & 0xFF) + ($rgb & 0xFF), 3);
            $count++;
        }
    }

    return $sum / $count;
}

test('the headline and its lines are drawn in white over a dark band at the bottom', function () {
    $image = app(ImageTextOverlay::class)->apply(overlayBackground(), 'TIỆC TẤT NIÊN SỚM · Chốt ngày, địa điểm, concept · Đỡ rối, đỡ tốn kém');

    $info = getimagesizefromstring($image->content);
    $bottom = overlayRegionStats($image, 600, 1024);
    $top = overlayRegionStats($image, 0, 300);

    expect($image->mime)->toBe('image/jpeg')
        ->and($info['mime'])->toBe('image/jpeg')
        ->and([$info[0], $info[1]])->toBe([1024, 1024])
        ->and($bottom['white'])->toBeGreaterThan(500)
        ->and(overlayAverageBrightness($image, 1004, 1024))->toBeLessThan(70)
        ->and($top['white'])->toBe(0)
        ->and($top['darkest'])->toBeGreaterThan(100);
});

test('a long headline wraps and shrinks inside the safe margins', function () {
    $image = app(ImageTextOverlay::class)->apply(overlayBackground(), str_repeat('Fanpage của bạn đã sẵn sàng đón khách cuối năm chưa? ', 4));
    $canvas = imagecreatefromstring($image->content);
    $edge = (int) round(1024 * 0.06) - 4;
    $whiteAtEdges = 0;

    for ($y = 0; $y < 1024; $y += 2) {
        foreach ([...range(0, $edge), ...range(1023 - $edge, 1023)] as $x) {
            $rgb = imagecolorat($canvas, $x, $y);
            $whiteAtEdges += intdiv((($rgb >> 16) & 0xFF) + (($rgb >> 8) & 0xFF) + ($rgb & 0xFF), 3) > 230 ? 1 : 0;
        }
    }

    expect($whiteAtEdges)->toBe(0)
        ->and(overlayRegionStats($image, 300, 1024)['white'])->toBeGreaterThan(500);
});

test('the overlay font draws Vietnamese marks', function () {
    $plain = imagettfbbox(48, 0, ImageTextOverlay::headlineFont(), 'TIEC TAT NIEN');
    $marked = imagettfbbox(48, 0, ImageTextOverlay::headlineFont(), 'TIỆC TẤT NIÊN');

    expect(ImageTextOverlay::headlineFont())->toEndWith('resources/fonts/BeVietnamPro/BeVietnamPro-Bold.ttf')
        ->and(ImageTextOverlay::detailFont())->toBeFile()
        ->and(resource_path('fonts/BeVietnamPro/OFL.txt'))->toBeFile()
        ->and(abs($marked[7] - $marked[1]))->toBeGreaterThan(abs($plain[7] - $plain[1]));
});

test('a row without on-image text keeps the plain background', function (string $text) {
    $background = overlayBackground();

    expect(app(ImageTextOverlay::class)->apply($background, $text))->toBe($background);
})->with(['empty' => [''], 'spaces' => ['   '], 'only separators' => [' · · ']]);

test('an image that cannot be read fails the generation', function () {
    app(ImageTextOverlay::class)->apply(new GeneratedImage('not an image', 'image/jpeg'), 'Headline');
})->throws(ContentPlanImageException::class);
