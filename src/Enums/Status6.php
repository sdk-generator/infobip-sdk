<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Status6: string
{
    case CANCELED = 'CANCELED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
    case SUCCESS = 'SUCCESS';
    case UNKNOWN = 'UNKNOWN';
}
