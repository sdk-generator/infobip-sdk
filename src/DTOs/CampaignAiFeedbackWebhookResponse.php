<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CampaignAiFeedbackWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookResponse extends DTO
{
    public CampaignAiFeedbackWebhookResponseResults $results;
}
