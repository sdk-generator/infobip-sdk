<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Tells the type of user event that took place.
 *
 * Used by:
 * - cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77.NotificationType
 */
enum NotificationTypeEnum: string
{
    case AUDIENCEUPLOADSTATUS = 'AUDIENCE_UPLOAD_STATUS';
    case MARKETINGCLICK = 'MARKETING_CLICK';
}
