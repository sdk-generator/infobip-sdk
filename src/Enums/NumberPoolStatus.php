<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NumberPoolStatus: string
{
    case INVALID = 'INVALID';
    case PENDINGVERIFICATION = 'PENDING_VERIFICATION';
    case SUBMITTEDFORVERIFICATION = 'SUBMITTED_FOR_VERIFICATION';
    case VALID = 'VALID';
}
