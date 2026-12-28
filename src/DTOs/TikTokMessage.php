<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \InfobipSDK\DTOs\TikTokMessage\AdvancedWebhooksWithSeen;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokMessage extends DTO
{
    #[Discriminator('type', ['IMAGE' => TikTokOutboundImageContent::class, 'SHARE_POST' => TikTokOutboundSharePostContent::class, 'TEXT' => TikTokOutboundTextContent::class]), Required]
    public TikTokOutboundImageContent|TikTokOutboundSharePostContent|TikTokOutboundTextContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public TikTokMessageOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public AdvancedWebhooksWithSeen $webhooks;
}
