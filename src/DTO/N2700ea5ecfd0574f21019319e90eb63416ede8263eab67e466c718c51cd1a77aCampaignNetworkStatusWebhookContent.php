<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignRegistrar,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookCampaignNetworkStatus
};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignNetworkStatusWebhookContent extends DTO
{
    public string $campaignId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignRegistrar $campaignNetwork;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookCampaignNetworkStatus $campaignNetworkStatus;
}
