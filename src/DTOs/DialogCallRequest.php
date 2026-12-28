<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Models\DTO;

final class DialogCallRequest extends DTO
{
    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    public StringMap $customData;

    public CallEndpoint $endpoint;

    public string $from;

    public string $fromDisplayName;

    public MachineDetectionRequest $machineDetection;
}
