<?php

declare(strict_types=1);

namespace App\Enums\Idea;

enum ApprovalStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
