<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppEventArray;
use \InfobipSDK\DTOs\Whatsapp\Resource1\Events\Post\DefaultEventRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppEventRequest extends DTO
{
    #[Required, Length(min: 1)]
    public WhatsAppEventArray $events;

    public DefaultEventRequestOptions $options;
}
