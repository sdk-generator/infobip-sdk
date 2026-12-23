<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Models\DTO;

final class WebhookCallbackRequest2 extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public CallbackEndpoint $endpoint;

    public string $from;

    public string $startTime;

    public string $to;
}
