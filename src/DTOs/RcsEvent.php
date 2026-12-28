<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsEvent extends DTO
{
    #[Discriminator('type', ['SEEN' => RcsOutboundEventSeenContent::class, 'TYPING_INDICATOR' => RcsOutboundEventTypingIndicatorContent::class]), Required]
    public RcsOutboundEventSeenContent|RcsOutboundEventTypingIndicatorContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public RcsEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
