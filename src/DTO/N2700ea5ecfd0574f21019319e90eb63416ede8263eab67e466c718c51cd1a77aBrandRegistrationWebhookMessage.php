<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event2;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrationWebhookMessage extends DTO
{
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrationWebhookContent $content;

    public Event2 $event;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandWebhookPlatform $platform;

    public string $receivedAt;
}
