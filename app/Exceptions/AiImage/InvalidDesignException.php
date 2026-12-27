<?php

declare(strict_types=1);

namespace App\Exceptions\AiImage;

use RuntimeException;

/**
 * The AI's answer is not a drawing the app accepts, or it could not be drawn.
 */
class InvalidDesignException extends RuntimeException {}
