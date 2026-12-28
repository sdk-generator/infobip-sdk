<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TikTokEventArray;
use \InfobipSDK\DTOs\TikTokEventRequest\DefaultEventRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokEventRequest extends DTO
{
    #[Required, Length(min: 1)]
    public TikTokEventArray $events;

    public DefaultEventRequestOptions $options;
}
