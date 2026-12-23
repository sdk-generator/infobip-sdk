<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SilentMobileVerificationResultResponseResult: string
{
    case ERROR = 'ERROR';
    case INVALID = 'INVALID';
    case VALID = 'VALID';
}
