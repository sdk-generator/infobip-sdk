<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UserTokenRefreshStatus: string
{
    case NOTREFRESHED = 'NOT_REFRESHED';
    case REFRESHED = 'REFRESHED';
    case UNKNOWN = 'UNKNOWN';
}
