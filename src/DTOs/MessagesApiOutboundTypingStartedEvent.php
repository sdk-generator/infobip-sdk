<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ToDestinationArray;
use \InfobipSDK\Enums\{MessagesApiOutboundEventType, OutboundTypingStartedEventChannel};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundTypingStartedEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    #[Required]
    public OutboundTypingStartedEventChannel $channel;

    #[Required, Length(min: 1)]
    public ToDestinationArray $destinations;

    public MessagesApiEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
