<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event25;
use \SDKRuntime\Models\DTO;

final class CampaignStatusWebhookMessage extends DTO
{
    public CampaignStatusWebhookContent $content;

    public Event25 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
