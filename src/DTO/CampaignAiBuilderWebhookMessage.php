<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event21;
use \SDKRuntime\Models\DTO;

final class CampaignAiBuilderWebhookMessage extends DTO
{
    public CampaignAiBuilderWebhookContent $content;

    public Event21 $event;

    public CampaignWebhookPlatform $platform;

    public string $receivedAt;
}
