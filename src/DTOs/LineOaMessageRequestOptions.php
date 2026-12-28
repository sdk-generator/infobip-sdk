<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineOa\Resource1\Messages\Post\RequestSchedulingSettings;
use \InfobipSDK\Enums\ClientPriority;
use \SDKRuntime\Models\DTO;

final class LineOaMessageRequestOptions extends DTO
{
    public ClientPriority $priority;

    public RequestSchedulingSettings $schedule;
}
