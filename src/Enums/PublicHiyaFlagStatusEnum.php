<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Overall spam flag status.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.PublicHiyaFlagStatus
 */
enum PublicHiyaFlagStatusEnum: string
{
    case FLAGGED = 'FLAGGED';
    case MIXEDHIGH = 'MIXED_HIGH';
    case MIXEDLOW = 'MIXED_LOW';
    case UNFLAGGED = 'UNFLAGGED';
    case UNKNOWN = 'UNKNOWN';
}
