<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokEvent extends DTO
{
    #[Discriminator('type', ['MARK_AS_READ' => TikTokOutboundEventMarkAsReadContent::class, 'TYPING_INDICATOR' => TikTokOutboundEventTypingIndicatorContent::class]), Required]
    public TikTokOutboundEventMarkAsReadContent|TikTokOutboundEventTypingIndicatorContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public TikTokEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
