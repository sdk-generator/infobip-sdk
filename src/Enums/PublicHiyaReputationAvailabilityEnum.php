<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Whether reputation data is available for this number.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.PublicHiyaReputationAvailability
 */
enum PublicHiyaReputationAvailabilityEnum: string
{
    case AVAILABLE = 'AVAILABLE';
    case NOTFOUND = 'NOT_FOUND';
    case UNAVAILABLE = 'UNAVAILABLE';
    case UNKNOWN = 'UNKNOWN';
}
