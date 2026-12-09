<?php

declare(strict_types=1);

namespace App\Exceptions\ContentPlan;

use RuntimeException;

/**
 * A post could not be published to the Facebook Page. `retryable` is false when trying again cannot help
 * (the Page is not connected, the token expired, a permission is missing).
 */
class PagePublishException extends RuntimeException
{
    public function __construct(string $message, public readonly bool $retryable = true)
    {
        parent::__construct($message);
    }
}
