<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.RichContentFreeFormButtonType
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.TextAndImageFreeFormButtonType
 * - 58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fb.GeneralButtonType
 * - 58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fb.TextAndImageButtonType
 */
enum RichContentFreeFormButtonTypeEnum: string
{
    case ADDCHANNEL = 'ADD_CHANNEL';
    case APPLINK = 'APP_LINK';
    case BOTKEYWORD = 'BOT_KEYWORD';
    case BUSINESSFORM = 'BUSINESS_FORM';
    case MESSAGEDELIVERY = 'MESSAGE_DELIVERY';
    case URL = 'URL';
}
