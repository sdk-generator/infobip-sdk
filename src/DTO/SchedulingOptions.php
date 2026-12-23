<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SchedulingOptions extends DTO
{
    public TimeWindow $callingTimeWindow;

    public string $startTime;
}
