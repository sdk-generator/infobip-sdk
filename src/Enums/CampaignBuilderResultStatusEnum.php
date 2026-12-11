<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Current status of the campaign builder job.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.CampaignBuilderResultStatus
 */
enum CampaignBuilderResultStatusEnum: string
{
    case COMPLETED = 'COMPLETED';
    case FAILED = 'FAILED';
    case PROCESSING = 'PROCESSING';
}
