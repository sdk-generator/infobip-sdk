<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Provider type.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.PegasusProviderTrunkType
 */
enum PegasusProviderTrunkTypeEnum: string
{
    case CISCOWEBEX = 'CISCO_WEBEX';
    case FRESHWORKS = 'FRESHWORKS';
    case GENESYSCLOUD = 'GENESYS_CLOUD';
    case MICROSOFTDIRECTROUTING = 'MICROSOFT_DIRECT_ROUTING';
    case OPENAIREALTIME = 'OPENAI_REALTIME';
    case TWILIO = 'TWILIO';
}
