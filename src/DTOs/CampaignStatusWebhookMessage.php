<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CampaignStatusWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookMessage extends DTO
{
    public CampaignStatusWebhookContent $content;

    public CampaignStatusWebhookMessageEvent $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
