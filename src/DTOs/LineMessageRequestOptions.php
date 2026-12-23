<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class LineMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings4 $schedule;
}
