<?php

declare(strict_types=1);

namespace App\Integrations\EsNsi\Enums;

enum SyncStatus: string
{
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case NEED_RESEND = 'need_resend';
    case FAILED = 'failed';
}
