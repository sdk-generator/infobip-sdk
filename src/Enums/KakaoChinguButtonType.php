<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum KakaoChinguButtonType: string
{
    case APPLINK = 'APP_LINK';
    case BOTKEYWORD = 'BOT_KEYWORD';
    case MESSAGEDELIVERY = 'MESSAGE_DELIVERY';
    case URL = 'URL';
}
