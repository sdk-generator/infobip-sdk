<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ToDestinationArray;
use \InfobipSDK\Enums\MessagesApiOutboundEventType;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundTypingStoppedEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    #[Wire('channel')]
    public const string CHANNEL = 'APPLE_MB';

    #[Required, Length(min: 1)]
    public ToDestinationArray $destinations;

    public MessagesApiEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
