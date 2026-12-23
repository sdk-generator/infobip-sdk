<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PinType: string
{
    case ALPHA = 'ALPHA';
    case ALPHANUMERIC = 'ALPHANUMERIC';
    case HEX = 'HEX';
    case NUMERIC = 'NUMERIC';
}
