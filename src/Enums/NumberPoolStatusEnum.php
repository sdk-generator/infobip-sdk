<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.NumberPoolStatus
 */
enum NumberPoolStatusEnum: string
{
    case INVALID = 'INVALID';
    case PENDINGVERIFICATION = 'PENDING_VERIFICATION';
    case SUBMITTEDFORVERIFICATION = 'SUBMITTED_FOR_VERIFICATION';
    case VALID = 'VALID';
}
