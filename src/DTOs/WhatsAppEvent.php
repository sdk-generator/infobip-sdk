<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppEventDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppEvent extends DTO
{
    #[Discriminator('type', ['TYPING_INDICATOR' => WhatsAppOutboundEventTypingIndicatorContent::class]), Required]
    public WhatsAppOutboundEventTypingIndicatorContent $content;

    #[Required, Items(min: 1, max: 1)]
    public WhatsAppEventDestinations $destinations;

    public WhatsAppEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
