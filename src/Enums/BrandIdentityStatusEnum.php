<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The status of the brand as determined by the registrar.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandStatus.BrandIdentityStatus
 */
enum BrandIdentityStatusEnum: string
{
    case SELFDECLARED = 'SELF_DECLARED';
    case UNVERIFIED = 'UNVERIFIED';
    case VERIFIED = 'VERIFIED';
    case VETTEDVERIFIED = 'VETTED_VERIFIED';
}
