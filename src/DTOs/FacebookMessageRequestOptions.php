<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\FacebookMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class FacebookMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
