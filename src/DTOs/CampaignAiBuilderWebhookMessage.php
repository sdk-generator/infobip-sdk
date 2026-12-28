<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CampaignAiBuilderWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class CampaignAiBuilderWebhookMessage extends DTO
{
    public CampaignAiBuilderWebhookContent $content;

    public CampaignAiBuilderWebhookMessageEvent $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
