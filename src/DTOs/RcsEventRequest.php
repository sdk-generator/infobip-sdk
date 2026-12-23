<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public RcsEventRequestEvents $events;
}
