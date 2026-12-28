<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PegasusProviderTrunkType: string
{
    case CISCOWEBEX = 'CISCO_WEBEX';
    case FRESHWORKS = 'FRESHWORKS';
    case GENESYSCLOUD = 'GENESYS_CLOUD';
    case MICROSOFTDIRECTROUTING = 'MICROSOFT_DIRECT_ROUTING';
    case OPENAIREALTIME = 'OPENAI_REALTIME';
    case TWILIO = 'TWILIO';
}
