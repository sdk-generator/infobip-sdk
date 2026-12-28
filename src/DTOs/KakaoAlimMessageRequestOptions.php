<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\KakaoAlimMessageRequestOptions\RequestSchedulingSettings;
use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class KakaoAlimMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings $schedule;
}
