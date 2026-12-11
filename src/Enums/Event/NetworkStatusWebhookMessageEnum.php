<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Event;

/**
 * The name of the event.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.CampaignNetworkStatusWebhookMessage.Event
 */
enum NetworkStatusWebhookMessageEnum: string
{
    case CAMPAIGNNETWORKSTATUSUPDATE = 'CAMPAIGN_NETWORK_STATUS_UPDATE';
}
