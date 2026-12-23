<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event22;
use \SDKRuntime\Models\DTO;

final class CampaignAiBuilderWebhookMessage extends DTO
{
    public CampaignAiBuilderWebhookContent $content;

    public Event22 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
