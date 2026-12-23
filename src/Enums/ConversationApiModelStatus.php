<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationApiModelStatus: string
{
    case CLOSED = 'CLOSED';
    case OPEN = 'OPEN';
    case SOLVED = 'SOLVED';
    case WAITING = 'WAITING';
}
