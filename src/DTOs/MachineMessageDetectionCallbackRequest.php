<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AmdStatus, CallDirection};
use \SDKRuntime\Models\DTO;

final class MachineMessageDetectionCallbackRequest extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public CallbackEndpoint $endpoint;

    public string $from;

    public AmdStatus $machineDetectionResult;

    public string $startTime;

    public string $to;
}
