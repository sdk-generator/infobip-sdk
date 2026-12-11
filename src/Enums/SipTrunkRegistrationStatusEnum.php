<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * SIP trunk registration status.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.SipTrunkRegistrationStatus
 */
enum SipTrunkRegistrationStatusEnum: string
{
    case REGISTERED = 'REGISTERED';
    case UNREGISTERED = 'UNREGISTERED';
}
