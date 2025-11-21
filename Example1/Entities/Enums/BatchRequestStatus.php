<?php

declare(strict_types=1);

namespace App\Services\Example1\Entities\Enums;

enum BatchRequestStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
}
