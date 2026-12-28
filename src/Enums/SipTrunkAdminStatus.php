<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SipTrunkAdminStatus: string
{
    case DISABLED = 'DISABLED';
    case ENABLED = 'ENABLED';
    case SYSTEMDISABLED = 'SYSTEM_DISABLED';
}
