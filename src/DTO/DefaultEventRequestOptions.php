<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DefaultEventRequestOptions extends DTO
{
    public RequestSchedulingSettings12 $schedule;
}
