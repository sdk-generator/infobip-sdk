<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TextAndImageFreeFormButtonType: string
{
    case ADDCHANNEL = 'ADD_CHANNEL';
    case APPLINK = 'APP_LINK';
    case BOTKEYWORD = 'BOT_KEYWORD';
    case BUSINESSFORM = 'BUSINESS_FORM';
    case MESSAGEDELIVERY = 'MESSAGE_DELIVERY';
    case URL = 'URL';
}
