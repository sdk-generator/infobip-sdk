<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class KakaoAlimMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings5 $schedule;
}
