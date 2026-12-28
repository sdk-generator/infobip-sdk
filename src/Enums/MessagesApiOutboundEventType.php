<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiOutboundEventType: string
{
    case SEEN = 'SEEN';
    case TYPINGSTARTED = 'TYPING_STARTED';
    case TYPINGSTOPPED = 'TYPING_STOPPED';
}
