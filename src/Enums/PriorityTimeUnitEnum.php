<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The  unit of time for the priority request.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.PriorityTimeUnit
 */
enum PriorityTimeUnitEnum: string
{
    case DAYS = 'DAYS';
    case HOURS = 'HOURS';
}
