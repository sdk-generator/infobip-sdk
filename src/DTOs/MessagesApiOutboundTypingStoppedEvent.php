<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiOutboundTypingStoppedEventDestinations;
use \InfobipSDK\Enums\{MessagesApiOutboundEventType, OutboundTypingStoppedEventChannel};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundTypingStoppedEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    public OutboundTypingStoppedEventChannel $channel;

    #[Items(min: 1)]
    public MessagesApiOutboundTypingStoppedEventDestinations $destinations;

    public MessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
