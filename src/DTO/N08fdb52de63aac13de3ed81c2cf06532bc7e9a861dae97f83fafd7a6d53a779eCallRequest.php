<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eCallRequest extends DTO
{
    #[Required]
    public string $callsConfigurationId;

    #[Format('int32'), Range(max: 60)]
    public int $connectTimeout;

    public StringMap $customData;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallEndpoint $endpoint;

    public string $externalId;

    public string $from;

    public string $fromDisplayName;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineDetectionRequest $machineDetection;

    #[Format('int32')]
    public int $maxDuration;

    #[Length(max: 128)]
    public string $parentCallId;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public N6665694460cb56ab854a173ada36805c85c7ec55584901d2f06225baf9b586cbCallRecordingRequest $recording;
}
