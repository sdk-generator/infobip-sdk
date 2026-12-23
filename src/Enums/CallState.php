<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallState: string
{
    case BUSY = 'BUSY';
    case CALLING = 'CALLING';
    case CANCELLED = 'CANCELLED';
    case ESTABLISHED = 'ESTABLISHED';
    case FAILED = 'FAILED';
    case FINISHED = 'FINISHED';
    case NOANSWER = 'NO_ANSWER';
    case PREESTABLISHED = 'PRE_ESTABLISHED';
    case RINGING = 'RINGING';
}
