<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public MessagesApiEventRequestEvents $events;
}
