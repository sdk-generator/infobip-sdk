<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The current status of sender's calling permission.<br>`NO_PERMISSION` - The end user has not granted calling permission to the sender.<br>`TEMPORARY` - The end user has granted a temporary calling permission to the sender.<br>`PERMANENT` - The end user has granted permanent calling permission to the sender.
 *
 * Used by:
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.CallingPermissionStatus
 */
enum CallingPermissionStatusEnum: string
{
    case NOPERMISSION = 'NO_PERMISSION';
    case PERMANENT = 'PERMANENT';
    case TEMPORARY = 'TEMPORARY';
}
