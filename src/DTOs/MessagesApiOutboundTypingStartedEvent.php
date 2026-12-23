<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiOutboundTypingStartedEventDestinations;
use \InfobipSDK\Enums\{MessagesApiOutboundEventType, OutboundTypingStartedEventChannel};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundTypingStartedEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    public OutboundTypingStartedEventChannel $channel;

    #[Items(min: 1)]
    public MessagesApiOutboundTypingStartedEventDestinations $destinations;

    public MessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
