<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Calls\Post\CallRecordingRequest;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ActionCallRequest extends DTO
{
    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    public StringMap $customData;

    #[Required]
    public CallEndpoint $endpoint;

    public string $from;

    public string $fromDisplayName;

    public MachineDetectionRequest $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    public CallRecordingRequest $recording;
}
