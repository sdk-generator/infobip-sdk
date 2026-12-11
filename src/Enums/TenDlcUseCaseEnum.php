<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Campaign use case.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.TenDlcUseCase
 */
enum TenDlcUseCaseEnum: string
{
    case ALERTS = 'ALERTS';
    case CHAT = 'CHAT';
    case DONATION = 'DONATION';
    case EDUCATION = 'EDUCATION';
    case FRAUDALERTS = 'FRAUD_ALERTS';
    case M2M = 'M2M';
    case POLITICAL = 'POLITICAL';
    case PROMOTIONALMARKETING = 'PROMOTIONAL_MARKETING';
    case PUBLICSERVICEANNOUNCEMENT = 'PUBLIC_SERVICE_ANNOUNCEMENT';
    case SWEEPSTAKE = 'SWEEPSTAKE';
    case TWOFACTORAUTH = 'TWO_FACTOR_AUTH';
    case VOTINGPOLLING = 'VOTING_POLLING';
}
