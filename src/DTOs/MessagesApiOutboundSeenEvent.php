<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ToDestinationArray;
use \InfobipSDK\Enums\MessagesApiOutboundEventType;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class MessagesApiOutboundSeenEvent extends DTO
{
    #[Required]
    public MessagesApiOutboundEventType $event;

    #[Wire('channel')]
    public const string CHANNEL = 'RCS';

    #[Required, Length(min: 1, max: 1)]
    public ToDestinationArray $destinations;

    #[Required, Length(min: 1)]
    public string $messageId;

    public MessagesApiEventOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;
}
