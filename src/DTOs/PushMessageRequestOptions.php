<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\PushMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class PushMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
