<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\DTOs\Calls\Resource1\Calls\Post\CallRecordingRequest;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class CallRequest extends DTO
{
    #[Required]
    public string $callsConfigurationId;

    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    public StringMap $customData;

    #[Required]
    public CallEndpoint $endpoint;

    public string $externalId;

    public string $from;

    public string $fromDisplayName;

    public MachineDetectionRequest $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    #[Length(max: 128)]
    public string $parentCallId;

    public Platform $platform;

    public CallRecordingRequest $recording;
}
