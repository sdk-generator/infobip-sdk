<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DefaultTemplateApiResponseQuality: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case MEDIUM = 'MEDIUM';
    case UNKNOWN = 'UNKNOWN';
}
