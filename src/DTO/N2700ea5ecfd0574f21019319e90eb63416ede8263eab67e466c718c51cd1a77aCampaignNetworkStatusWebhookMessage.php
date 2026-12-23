<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Event6;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignNetworkStatusWebhookMessage extends DTO
{
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignNetworkStatusWebhookContent $content;

    public Event6 $event;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignWebhookPlatform $platform;

    public string $receivedAt;
}
