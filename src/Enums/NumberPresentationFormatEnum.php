<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Format in which numbers are sent to a SIP trunk.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.NumberPresentationFormat
 */
enum NumberPresentationFormatEnum: string
{
    case E164 = 'E164';
    case INTERNATIONAL = 'INTERNATIONAL';
    case USNATIONAL = 'US_NATIONAL';
}
