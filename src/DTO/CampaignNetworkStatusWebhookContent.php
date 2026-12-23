<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{CampaignRegistrar, WebhookCampaignNetworkStatus};
use \SDKRuntime\Models\DTO;

final class CampaignNetworkStatusWebhookContent extends DTO
{
    public string $campaignId;

    public CampaignRegistrar $campaignNetwork;

    public WebhookCampaignNetworkStatus $campaignNetworkStatus;
}
