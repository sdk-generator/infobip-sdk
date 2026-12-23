<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationEventPayloadStatus: string
{
    case CLOSED = 'CLOSED';
    case OPEN = 'OPEN';
    case PENDING = 'PENDING';
    case SOLVED = 'SOLVED';
    case WAITING = 'WAITING';
}
