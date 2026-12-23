<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignStatusWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookResponse extends DTO
{
    public CampaignStatusWebhookResponseResults $results;
}
