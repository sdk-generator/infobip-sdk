<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiChannelDestinationArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ChannelsDestination extends DTO
{
    #[Required, Length(min: 1)]
    public MessagesApiChannelDestinationArray $byChannel;

    #[Length(min: 0, max: 200)]
    public string $messageId;
}
