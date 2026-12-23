<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BrandRegistrationWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookMessage extends DTO
{
    public BrandRegistrationWebhookContent $content;

    public BrandRegistrationWebhookMessageEvent $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
