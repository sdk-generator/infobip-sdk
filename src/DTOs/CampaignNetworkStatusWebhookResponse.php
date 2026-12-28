<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignNetworkStatusWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class CampaignNetworkStatusWebhookResponse extends DTO
{
    public CampaignNetworkStatusWebhookMessageArray $results;
}
