<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event22;
use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookMessage extends DTO
{
    public CampaignAiFeedbackWebhookContent $content;

    public Event22 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
