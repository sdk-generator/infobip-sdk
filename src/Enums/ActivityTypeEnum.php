<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of activity that occurred.
 *
 * Used by:
 * - 7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352e.ActivityType
 */
enum ActivityTypeEnum: string
{
    case CONNECTED = 'CONNECTED';
    case DISCONNECTED = 'DISCONNECTED';
}
