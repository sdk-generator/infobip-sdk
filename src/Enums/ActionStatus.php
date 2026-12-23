<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActionStatus: string
{
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case INPROGRESS = 'IN_PROGRESS';
    case PENDING = 'PENDING';
}
