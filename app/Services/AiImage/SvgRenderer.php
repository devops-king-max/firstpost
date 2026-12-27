<?php

declare(strict_types=1);

namespace App\Services\AiImage;

use App\Enums\AiImage\Size;
use App\Exceptions\AiImage\InvalidDesignException;
use Illuminate\Process\Exceptions\ProcessTimedOutException;
use Illuminate\Support\Facades\Process;

/**
 * Draws a cleaned SVG as a PNG with rsvg-convert, using only the fonts shipped in `resources/fonts`.
 */
class SvgRenderer
{
    private const int TIMEOUT_SECONDS = 30;

    public function png(string $svg, Size $size): string
    {
        try {
            $result = Process::timeout(self::TIMEOUT_SECONDS)
                ->env(['FONTCONFIG_FILE' => resource_path('fonts/fonts.conf')])
                ->input($svg)
                ->run([
                    (string) config('trypost.image_studio.renderer'),
                    '--format=png',
                    "--width={$size->width()}",
                    "--height={$size->height()}",
                    '--background-color=white',
                ]);
        } catch (ProcessTimedOutException $exception) {
            throw new InvalidDesignException('The drawing took too long to render.', previous: $exception);
        }

        if ($result->failed() || blank($result->output())) {
            throw new InvalidDesignException("The drawing could not be rendered: {$result->errorOutput()}");
        }

        return $result->output();
    }
}
