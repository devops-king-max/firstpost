<?php

declare(strict_types=1);

namespace App\Exceptions\ContentPlan;

use RuntimeException;

/**
 * The image provider did not hand back a usable image (an error answer, no image, unreadable data).
 * Thrown so the generation job retries and, after its last try, marks the idea failed.
 */
class ContentPlanImageException extends RuntimeException {}
