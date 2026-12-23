<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{StringMap, Strings};
use \InfobipSDK\Enums\{
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallState,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611HangupSource
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCallLog extends DTO
{
    public string $answerTime;

    #[Length(max: 128)]
    public string $callId;

    public Strings $callsConfigurationIds;

    public Strings $conferenceIds;

    public StringMap $customData;

    #[Length(max: 128)]
    public string $dialogId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    public int $duration;

    public string $endTime;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallEndpoint $endpoint;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ErrorCodeInfo $errorCode;

    public string $externalId;

    public string $from;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611HangupSource $hangupSource;

    public bool $hasCameraVideo;

    public bool $hasScreenshareVideo;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineDetectionProperties $machineDetection;

    #[Length(max: 128)]
    public string $parentCallId;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public int $ringDuration;

    public string $sender;

    public string $startTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallState $state;

    public string $to;
}
