<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallingPermissionStatus: string
{
    case NOPERMISSION = 'NO_PERMISSION';
    case PERMANENT = 'PERMANENT';
    case TEMPORARY = 'TEMPORARY';
}
