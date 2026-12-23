<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiOutboundSeenEventDestinations;
use \InfobipSDK\Enums\{MessagesApiOutboundEventType, OutboundSeenEventChannel};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundSeenEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    public OutboundSeenEventChannel $channel;

    #[Items(min: 1, max: 1)]
    public MessagesApiOutboundSeenEventDestinations $destinations;

    #[Length(min: 1)]
    public string $messageId;

    public MessagesApiEventOptions $options;

    #[Length(min: 1)]
    public string $sender;
}
