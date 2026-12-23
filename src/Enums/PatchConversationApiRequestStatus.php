<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PatchConversationApiRequestStatus: string
{
    case CLOSED = 'CLOSED';
    case OPEN = 'OPEN';
    case SOLVED = 'SOLVED';
    case WAITING = 'WAITING';
}
