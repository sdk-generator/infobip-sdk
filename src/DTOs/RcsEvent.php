<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsEventDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsEvent extends DTO
{
    #[Discriminator('type', ['SEEN' => RcsOutboundEventSeenContent::class, 'TYPING_INDICATOR' => RcsOutboundEventTypingIndicatorContent::class]), Required]
    public RcsOutboundEventSeenContent|RcsOutboundEventTypingIndicatorContent $content;

    #[Required, Items(min: 1)]
    public RcsEventDestinations $destinations;

    public RcsEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
