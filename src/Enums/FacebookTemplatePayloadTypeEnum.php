<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0.FacebookTemplatePayloadType
 */
enum FacebookTemplatePayloadTypeEnum: string
{
    case BUTTON = 'BUTTON';
    case GENERIC = 'GENERIC';
    case MARKETINGMESSAGE = 'MARKETING_MESSAGE';
    case OPTIN = 'OPT_IN';
    case OPTINCAROUSEL = 'OPT_IN_CAROUSEL';
}
