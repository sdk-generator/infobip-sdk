<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of a priority
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.PriorityType
 */
enum PriorityTypeEnum: string
{
    case SHORTCODE = 'SHORT_CODE';
    case TENDLC = 'TEN_DLC';
    case TFN = 'TFN';
}
