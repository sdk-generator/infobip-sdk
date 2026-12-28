<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CampaignNetworkStatusWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class CampaignNetworkStatusWebhookMessage extends DTO
{
    public CampaignNetworkStatusWebhookContent $content;

    public CampaignNetworkStatusWebhookMessageEvent $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
