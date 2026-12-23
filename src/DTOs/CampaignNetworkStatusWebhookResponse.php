<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignNetworkStatusWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class CampaignNetworkStatusWebhookResponse extends DTO
{
    public CampaignNetworkStatusWebhookResponseResults $results;
}
