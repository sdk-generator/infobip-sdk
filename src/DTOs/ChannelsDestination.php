<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ChannelsDestinationByChannel;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class ChannelsDestination extends DTO
{
    #[Required, Items(min: 1)]
    public ChannelsDestinationByChannel $byChannel;

    #[Length(min: 0, max: 200)]
    public string $messageId;
}
