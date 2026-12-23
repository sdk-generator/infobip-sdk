<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignAiBuilderWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class CampaignAiBuilderWebhookResponse extends DTO
{
    public CampaignAiBuilderWebhookResponseResults $results;
}
