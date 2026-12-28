<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\KakaoAlim\Resource1\Logs\Get;

enum ButtonType: string
{
    case ADDCHANNEL = 'ADD_CHANNEL';
    case APPLINK = 'APP_LINK';
    case BOTKEYWORD = 'BOT_KEYWORD';
    case CHATBOTSWITCH = 'CHATBOT_SWITCH';
    case DELIVERYTRACKING = 'DELIVERY_TRACKING';
    case MESSAGEDELIVERY = 'MESSAGE_DELIVERY';
    case URL = 'URL';
}
