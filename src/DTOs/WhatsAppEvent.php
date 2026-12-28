<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppEvent extends DTO
{
    #[Discriminator('type', ['TYPING_INDICATOR' => WhatsAppOutboundEventTypingIndicatorContent::class]), Required]
    public WhatsAppOutboundEventTypingIndicatorContent $content;

    #[Required, Length(min: 1, max: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public WhatsAppEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
