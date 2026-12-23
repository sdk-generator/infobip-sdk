<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event19;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookMessage extends DTO
{
    public BrandRegistrationWebhookContent $content;

    public Event19 $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
