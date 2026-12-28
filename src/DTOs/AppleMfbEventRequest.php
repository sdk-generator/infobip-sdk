<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbEventArray;
use \InfobipSDK\DTOs\AppleMfbEventRequest\DefaultEventRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbEventRequest extends DTO
{
    #[Required, Length(min: 1)]
    public AppleMfbEventArray $events;

    public DefaultEventRequestOptions $options;
}
