<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallingPermissionActionName: string
{
    case SENDCALLPERMISSIONREQUEST = 'SEND_CALL_PERMISSION_REQUEST';
    case STARTCALL = 'START_CALL';
}
