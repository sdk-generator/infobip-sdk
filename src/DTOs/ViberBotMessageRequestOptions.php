<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\ViberBot\Resource1\Messages\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class ViberBotMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
