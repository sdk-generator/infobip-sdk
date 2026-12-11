<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The state of the campaign's registration with this network.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.NetworkState
 */
enum NetworkStateEnum: string
{
    case ACTIVE = 'ACTIVE';
    case CERTIFICATION = 'CERTIFICATION';
    case NOTREGISTERED = 'NOT_REGISTERED';
    case PENDING = 'PENDING';
}
