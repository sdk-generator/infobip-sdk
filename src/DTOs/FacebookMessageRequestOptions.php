<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class FacebookMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings9 $schedule;
}
