<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UrlDestinationHttpRequest extends DTO
{
    public string $applicationId;

    public string $callId;

    public string $from;

    public string $routeId;

    public string $startTime;

    public string $to;
}
