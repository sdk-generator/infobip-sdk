<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationEventType: string
{
    case TYPINGSTARTED = 'TYPING_STARTED';
    case TYPINGSTOPPED = 'TYPING_STOPPED';
}
