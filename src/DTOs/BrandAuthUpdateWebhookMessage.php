<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BrandAuthUpdateWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookMessage extends DTO
{
    public BrandAuthUpdateWebhookContent $content;

    public BrandAuthUpdateWebhookMessageEvent $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
