<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TikTokMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokMessage extends DTO
{
    #[Discriminator('type', ['IMAGE' => TikTokOutboundImageContent::class, 'SHARE_POST' => TikTokOutboundSharePostContent::class, 'TEXT' => TikTokOutboundTextContent::class]), Required]
    public TikTokOutboundImageContent|TikTokOutboundSharePostContent|TikTokOutboundTextContent $content;

    #[Required, Items(min: 1)]
    public TikTokMessageDestinations $destinations;

    public TikTokMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public AdvancedWebhooksWithSeen5 $webhooks;
}
