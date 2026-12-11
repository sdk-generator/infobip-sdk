<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Provider for imported brand vet.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.VettingProvider
 */
enum VettingProviderEnum: string
{
    case AEGISMOBILE = 'AEGIS_MOBILE';
    case CAMPAIGNVERIFY = 'CAMPAIGN_VERIFY';
    case WMCGLOBAL = 'WMC_GLOBAL';
}
