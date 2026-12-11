<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Policy type to indicate either standard, reduced or M2M policy
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.PolicyType
 */
enum PolicyTypeEnum: string
{
    case M2M = 'M2M';
    case REDUCED = 'REDUCED';
    case STANDARD = 'STANDARD';
}
