<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The type of vet.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.VettingType
 */
enum VettingTypeEnum: string
{
    case ENHANCED = 'ENHANCED';
    case POLITICAL = 'POLITICAL';
    case STANDARD = 'STANDARD';
}
