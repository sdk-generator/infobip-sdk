<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Time unit for in-app expiration.
 *
 * Used by:
 * - be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742.InAppExpirationTimeUnit
 * - be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742.PushOutboundContentOptionsInAppExpirationTimeUnit
 */
enum InAppExpirationTimeUnitEnum: string
{
    case HOURS = 'HOURS';
    case MINUTES = 'MINUTES';
}
