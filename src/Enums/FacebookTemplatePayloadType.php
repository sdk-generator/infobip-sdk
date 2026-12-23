<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FacebookTemplatePayloadType: string
{
    case BUTTON = 'BUTTON';
    case GENERIC = 'GENERIC';
    case MARKETINGMESSAGE = 'MARKETING_MESSAGE';
    case OPTIN = 'OPT_IN';
    case OPTINCAROUSEL = 'OPT_IN_CAROUSEL';
}
