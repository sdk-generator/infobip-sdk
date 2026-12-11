<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Current status of the appeal.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandAppealStatus
 */
enum BrandAppealStatusEnum: string
{
    case COMPLETED = 'COMPLETED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}
