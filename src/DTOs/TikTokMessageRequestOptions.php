<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class TikTokMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings16 $schedule;
}
