<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event24;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookMessage extends DTO
{
    public CampaignStatusWebhookContent $content;

    public Event24 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
