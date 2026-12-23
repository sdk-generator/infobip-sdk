<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event23;
use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookMessage extends DTO
{
    public CampaignAiFeedbackWebhookContent $content;

    public Event23 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
