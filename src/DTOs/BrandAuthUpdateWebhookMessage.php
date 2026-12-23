<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event19;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookMessage extends DTO
{
    public BrandAuthUpdateWebhookContent $content;

    public Event19 $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
