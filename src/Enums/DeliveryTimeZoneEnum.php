<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Sending time zone. If <code>null</code> is sent, <code>User time zone</code> will be set.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.DeliveryTimeZone
 */
enum DeliveryTimeZoneEnum: string
{
    case DESTINATIONTIMEZONE = 'DESTINATION_TIME_ZONE';
    case USERTIMEZONE = 'USER_TIME_ZONE';
}
