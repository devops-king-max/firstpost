<?php

declare(strict_types=1);

namespace App\Exceptions\ContentPlan;

use RuntimeException;

/**
 * The sheet or its URL cannot be read as a content plan (no header row, not a Google Sheet link).
 */
class InvalidContentPlanException extends RuntimeException {}
