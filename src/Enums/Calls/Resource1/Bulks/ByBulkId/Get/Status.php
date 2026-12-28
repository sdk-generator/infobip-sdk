<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Calls\Resource1\Bulks\ByBulkId\Get;

enum Status: string
{
    case CANCELED = 'CANCELED';
    case FAILED = 'FAILED';
    case FINISHED = 'FINISHED';
    case PAUSED = 'PAUSED';
    case PENDING = 'PENDING';
    case PROCESSING = 'PROCESSING';
}
