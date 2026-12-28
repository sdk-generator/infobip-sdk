<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\InstagramDmMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class InstagramDmMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
