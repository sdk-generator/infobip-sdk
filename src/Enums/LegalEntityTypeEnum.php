<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Legal entity type of the business.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.TollFreeBrand.LegalEntityType
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.TollFreeUnifiedNumberCampaignApiModel.LegalEntityType
 */
enum LegalEntityTypeEnum: string
{
    case GOVERNMENT = 'GOVERNMENT';
    case NONPROFIT = 'NON_PROFIT';
    case PRIVATECOMPANY = 'PRIVATE_COMPANY';
    case PUBLICCOMPANY = 'PUBLIC_COMPANY';
    case SOLEPROPRIETOR = 'SOLE_PROPRIETOR';
}
