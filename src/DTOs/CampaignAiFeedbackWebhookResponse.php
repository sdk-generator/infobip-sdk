<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignAiFeedbackWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookResponse extends DTO
{
    public CampaignAiFeedbackWebhookMessageArray $results;
}
