<?php

declare(strict_types=1);

namespace App\Enums\AiImage;

enum Status: string
{
    case Generating = 'generating';
    case Ready = 'ready';
    case Failed = 'failed';

    public const self DEFAULT = self::Generating;
}
