<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Current vetting status.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.PublicHiyaBusinessStatus
 */
enum PublicHiyaBusinessStatusEnum: string
{
    case ERRORDUNSMISMATCH = 'ERROR_DUNS_MISMATCH';
    case PENDING = 'PENDING';
    case REGISTERED = 'REGISTERED';
    case UNKNOWN = 'UNKNOWN';
}
