<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UserTokenStatus: string
{
    case NOTREFRESHED = 'NOT_REFRESHED';
    case REFRESHED = 'REFRESHED';
    case UNKNOWN = 'UNKNOWN';
}
