<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicHiyaPhoneNumberStatus: string
{
    case ERRORFRAUD = 'ERROR_FRAUD';
    case ERRORINVALID = 'ERROR_INVALID';
    case ERRORREGISTERED = 'ERROR_REGISTERED';
    case ERRORUNEXPECTED = 'ERROR_UNEXPECTED';
    case NOTFOUND = 'NOT_FOUND';
    case PENDING = 'PENDING';
    case REGISTERED = 'REGISTERED';
    case UNKNOWN = 'UNKNOWN';
}
