<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The status of vet.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BrandVetStatus
 */
enum BrandVetStatusEnum: string
{
    case FAILURE = 'FAILURE';
    case PENDING = 'PENDING';
    case SUCCESS = 'SUCCESS';
}
