<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Event20;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookMessage extends DTO
{
    public BrandRegistrationWebhookContent $content;

    public Event20 $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
