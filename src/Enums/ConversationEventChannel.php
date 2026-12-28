<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationEventChannel: string
{
    case APPLEBUSINESSCHAT = 'APPLE_BUSINESS_CHAT';
    case LIVECHAT = 'LIVE_CHAT';
    case RCS = 'RCS';
    case WHATSAPP = 'WHATSAPP';
}
