<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TikTokEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class TikTokEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public TikTokEventRequestEvents $events;

    public DefaultEventRequestOptions2 $options;
}
