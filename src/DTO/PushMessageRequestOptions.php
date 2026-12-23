<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PushMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings15 $schedule;
}
