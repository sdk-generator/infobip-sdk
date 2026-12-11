<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Method used to obtain consumer opt-in consent for messaging
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.CampaignBuilderOptInMethod
 */
enum CampaignBuilderOptInMethodEnum: string
{
    case IVR = 'IVR';
    case KEYWORD = 'KEYWORD';
    case ONLINE = 'ONLINE';
    case VERBAL = 'VERBAL';
}
