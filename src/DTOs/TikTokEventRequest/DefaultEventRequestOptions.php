<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\TikTokEventRequest;

use \InfobipSDK\DTOs\TikTokMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class DefaultEventRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
