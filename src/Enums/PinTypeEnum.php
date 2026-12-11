<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - c3b21d2ffef2552e10577daa67c904ac80618665b001ef386a4faefc515e78f3.PinType
 */
enum PinTypeEnum: string
{
    case ALPHA = 'ALPHA';
    case ALPHANUMERIC = 'ALPHANUMERIC';
    case HEX = 'HEX';
    case NUMERIC = 'NUMERIC';
}
