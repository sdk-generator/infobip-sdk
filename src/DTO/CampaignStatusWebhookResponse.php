<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CampaignStatusWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookResponse extends DTO
{
    public CampaignStatusWebhookResponseResults $results;
}
