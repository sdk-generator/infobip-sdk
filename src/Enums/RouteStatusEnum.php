<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates whether the route is enabled or not.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.RouteStatus
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.CallbackPermissionStatus
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.CallingStatus
 */
enum RouteStatusEnum: string
{
    case DISABLED = 'DISABLED';
    case ENABLED = 'ENABLED';
}
