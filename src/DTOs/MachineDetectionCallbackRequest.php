<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberMap;
use \InfobipSDK\Enums\{AmdStatus, CallDirection};
use \SDKRuntime\Models\DTO;

final class MachineDetectionCallbackRequest extends DTO
{
    public string $callId;

    public NumberMap $confidenceRating;

    public CallDirection $direction;

    public CallbackEndpoint $endpoint;

    public string $from;

    public AmdStatus $machineDetectionResult;

    public string $startTime;

    public string $to;
}
