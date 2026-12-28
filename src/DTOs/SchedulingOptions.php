<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SchedulingOptions extends DTO
{
    public TimeWindow $callingTimeWindow;

    public string $startTime;
}
