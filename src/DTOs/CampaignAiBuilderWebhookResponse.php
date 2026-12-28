<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignAiBuilderWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class CampaignAiBuilderWebhookResponse extends DTO
{
    public CampaignAiBuilderWebhookMessageArray $results;
}
