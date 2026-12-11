<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The state of the registration for this brand.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandRegistrationStatusPublic
 */
enum BrandRegistrationStatusPublicEnum: string
{
    case ACTIVE = 'ACTIVE';
    case PENDING = 'PENDING';
    case PENDING2FA = 'PENDING_2FA';
    case PENDINGAPPEAL = 'PENDING_APPEAL';
    case REJECTED = 'REJECTED';
    case SUCCESSPENDINGAPPEAL = 'SUCCESS_PENDING_APPEAL';
}
