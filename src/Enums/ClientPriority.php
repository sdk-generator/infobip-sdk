<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ClientPriority: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case STANDARD = 'STANDARD';
}
