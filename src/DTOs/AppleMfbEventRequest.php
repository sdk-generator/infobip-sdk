<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public AppleMfbEventRequestEvents $events;

    public DefaultEventRequestOptions $options;
}
