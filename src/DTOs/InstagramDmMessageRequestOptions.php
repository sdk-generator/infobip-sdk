<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InstagramDmMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings11 $schedule;
}
