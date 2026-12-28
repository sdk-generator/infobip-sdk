<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineMessageRequestOptions\RequestSchedulingSettings;
use \SDKRuntime\Models\DTO;

final class LineMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;
}
