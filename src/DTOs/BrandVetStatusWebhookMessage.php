<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BrandVetStatusWebhookMessageEvent;
use \SDKRuntime\Models\DTO;

final class BrandVetStatusWebhookMessage extends DTO
{
    public BrandVetStatusWebhookContent $content;

    public BrandVetStatusWebhookMessageEvent $event;

    public BrandWebhookPlatform $platform;

    public string $receivedAt;
}
