<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Push\Resource3\Messages\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class PushMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
