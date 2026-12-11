<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Campaign attributes that indicate special content characteristics
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.CampaignBuilderCampaignAttributes
 */
enum CampaignBuilderCampaignAttributesEnum: string
{
    case AGEGATED = 'AGE_GATED';
    case DIRECTLENDING = 'DIRECT_LENDING';
}
