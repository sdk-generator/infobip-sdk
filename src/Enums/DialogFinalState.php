<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DialogFinalState: string
{
    case BUSY = 'BUSY';
    case CANCELLED = 'CANCELLED';
    case FAILED = 'FAILED';
    case FINISHED = 'FINISHED';
    case NOANSWER = 'NO_ANSWER';
}
