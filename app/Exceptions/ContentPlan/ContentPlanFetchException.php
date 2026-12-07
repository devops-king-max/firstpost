<?php

declare(strict_types=1);

namespace App\Exceptions\ContentPlan;

use RuntimeException;

/**
 * Google did not hand back the tab's CSV (network error, a private sheet, a deleted tab).
 */
class ContentPlanFetchException extends RuntimeException {}
