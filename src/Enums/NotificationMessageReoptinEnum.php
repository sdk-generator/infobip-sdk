<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Is Reoptin ENABLED or DISABLED.
 *
 * Used by:
 * - cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77.NotificationMessageReoptin
 */
enum NotificationMessageReoptinEnum: string
{
    case DISABLED = 'DISABLED';
    case ENABLED = 'ENABLED';
    case UNKNOWN = 'UNKNOWN';
}
