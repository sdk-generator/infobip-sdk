<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Name of calling permission related action.<br>`START_CALL` - The action of establishing a new call with the end user.<br>`SEND_CALL_PERMISSION_REQUEST` - The action of sending new call permissions request messages to end user.
 *
 * Used by:
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.CallingPermissionActionName
 */
enum CallingPermissionActionNameEnum: string
{
    case SENDCALLPERMISSIONREQUEST = 'SEND_CALL_PERMISSION_REQUEST';
    case STARTCALL = 'START_CALL';
}
