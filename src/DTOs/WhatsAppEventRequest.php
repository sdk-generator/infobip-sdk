<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public WhatsAppEventRequestEvents $events;

    public DefaultEventRequestOptions3 $options;
}
