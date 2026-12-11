<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Action status.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.ActionStatus
 */
enum ActionStatusEnum: string
{
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case INPROGRESS = 'IN_PROGRESS';
    case PENDING = 'PENDING';
}
