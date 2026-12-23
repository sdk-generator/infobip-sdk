<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class LineMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings4 $schedule;
}
