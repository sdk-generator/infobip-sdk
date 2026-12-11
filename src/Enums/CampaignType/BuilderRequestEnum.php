<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\CampaignType;

/**
 * Campaign type.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.CampaignBuilderRequest.CampaignType
 */
enum BuilderRequestEnum: string
{
    case SHORTCODE = 'SHORT_CODE';
    case TENDIGITLONGCODE = 'TEN_DIGIT_LONG_CODE';
    case TOLLFREENUMBER = 'TOLL_FREE_NUMBER';
}
