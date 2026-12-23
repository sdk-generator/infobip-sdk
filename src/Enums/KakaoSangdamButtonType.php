<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum KakaoSangdamButtonType: string
{
    case CHATBOTSWITCH = 'CHATBOT_SWITCH';
    case OPENAPPLICATION = 'OPEN_APPLICATION';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case REPLYWITHTEXT = 'REPLY_WITH_TEXT';
}
