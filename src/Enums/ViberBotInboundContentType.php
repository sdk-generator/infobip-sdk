<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotInboundContentType: string
{
    case CONVERSATIONSTARTED = 'CONVERSATION_STARTED';
    case DELIVERED = 'DELIVERED';
    case MESSAGE = 'MESSAGE';
    case SUBSCRIBED = 'SUBSCRIBED';
    case UNSUBSCRIBED = 'UNSUBSCRIBED';
}
