<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PinError: string
{
    case NOMOREPINATTEMPTS = 'NO_MORE_PIN_ATTEMPTS';
    case TTLEXPIRED = 'TTL_EXPIRED';
    case WRONGPIN = 'WRONG_PIN';
}
