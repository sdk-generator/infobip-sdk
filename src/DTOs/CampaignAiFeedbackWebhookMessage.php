<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CampaignAiFeedbackWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class CampaignAiFeedbackWebhookMessage extends DTO
{
    public CampaignAiFeedbackWebhookContent $content;

    public CampaignAiFeedbackWebhookMessageEvent $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
