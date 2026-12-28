<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Messenger\Resource1\Messages\Post\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class FacebookMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
