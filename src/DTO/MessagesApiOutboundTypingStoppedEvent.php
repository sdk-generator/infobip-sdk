<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\MessagesApiOutboundTypingStoppedEventDestinations;
use \InfobipSDK\Enums\{InboundTypingStoppedChannel, MessagesApiOutboundEventType};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundTypingStoppedEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    public InboundTypingStoppedChannel $channel;

    #[Items(min: 1)]
    public MessagesApiOutboundTypingStoppedEventDestinations $destinations;

    public MessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
