<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineOaMessageRequestOptions\RequestSchedulingSettings;
use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class LineOaMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings $schedule;
}
