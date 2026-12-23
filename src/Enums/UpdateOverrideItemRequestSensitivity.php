<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UpdateOverrideItemRequestSensitivity: string
{
    case CONSERVATIVE = 'CONSERVATIVE';
    case LOW = 'LOW';
    case NORMAL = 'NORMAL';
    case STRICT = 'STRICT';
    case VERYSTRICT = 'VERY_STRICT';
}
