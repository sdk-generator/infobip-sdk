<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookContent extends DTO
{
    public string $aiCampaignFeedbackRequestUuid;
}
