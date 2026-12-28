<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiEventRequest\Events;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiEventRequest extends DTO
{
    #[Required, Length(min: 1)]
    public Events $events;
}
