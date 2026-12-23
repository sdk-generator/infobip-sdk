<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event18;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookMessage extends DTO
{
    public BrandAuthUpdateWebhookContent $content;

    public Event18 $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
