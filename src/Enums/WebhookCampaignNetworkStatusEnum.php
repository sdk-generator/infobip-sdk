<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The new campaign registration status for a given network.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.WebhookCampaignNetworkStatus
 */
enum WebhookCampaignNetworkStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
}
