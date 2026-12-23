<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event21;
use \SDKRuntime\Models\DTO;

final class BrandVetStatusWebhookMessage extends DTO
{
    public BrandVetStatusWebhookContent $content;

    public Event21 $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
