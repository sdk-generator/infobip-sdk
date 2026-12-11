<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215.KakaoSangdamButtonType
 */
enum KakaoSangdamButtonTypeEnum: string
{
    case CHATBOTSWITCH = 'CHATBOT_SWITCH';
    case OPENAPPLICATION = 'OPEN_APPLICATION';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case REPLYWITHTEXT = 'REPLY_WITH_TEXT';
}
