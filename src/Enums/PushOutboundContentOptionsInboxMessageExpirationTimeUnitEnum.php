<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Time unit for inbox message expiration. Only applicable when inboxTopic is present.
 *
 * Used by:
 * - be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742.PushOutboundContentOptionsInboxMessageExpirationTimeUnit
 */
enum PushOutboundContentOptionsInboxMessageExpirationTimeUnitEnum: string
{
    case DAYS = 'DAYS';
    case MONTHS = 'MONTHS';
}
