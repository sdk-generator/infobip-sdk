<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of notification. This field is present only when the user stops or resumes Marketing Messages.
 *
 * Used by:
 * - cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77.UserTokenRefreshStatus
 * - cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77.UserTokenStatus
 */
enum UserTokenRefreshStatusEnum: string
{
    case NOTREFRESHED = 'NOT_REFRESHED';
    case REFRESHED = 'REFRESHED';
    case UNKNOWN = 'UNKNOWN';
}
