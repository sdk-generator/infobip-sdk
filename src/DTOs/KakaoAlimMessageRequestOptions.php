<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\KakaoAlim\Resource1\Messages\Post\RequestSchedulingSettings;
use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class KakaoAlimMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings $schedule;
}
