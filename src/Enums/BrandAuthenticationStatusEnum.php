<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The status of brand authentication applicable for TENDLC_PUBLIC_COMPANY brand type.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandStatus.BrandAuthenticationStatus
 */
enum BrandAuthenticationStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
    case EXPIRED = 'EXPIRED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
}
