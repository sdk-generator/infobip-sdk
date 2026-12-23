<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiInboundEventType: string
{
    case MO = 'MO';
    case TYPINGSTARTED = 'TYPING_STARTED';
    case TYPINGSTOPPED = 'TYPING_STOPPED';
}
