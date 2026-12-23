<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Channel2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiChannelDestination extends DTO
{
    #[Required]
    public Channel2 $channel;

    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Required, Length(min: 1)]
    public string $to;
}
