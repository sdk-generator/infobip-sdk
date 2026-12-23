<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Models\DTO;

final class DialCallbackRequest extends DTO
{
    public string $callId;

    public DialData $dialData;

    public CallDirection $direction;

    public CallbackEndpoint $endpoint;

    public string $from;

    public string $startTime;

    public string $to;
}
