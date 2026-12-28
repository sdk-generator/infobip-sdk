<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignStatusWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookResponse extends DTO
{
    public CampaignStatusWebhookMessageArray $results;
}
