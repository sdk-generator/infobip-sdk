<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{StringMap, Strings};
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\Enums\{CallDirection, CallState};
use \InfobipSDK\Enums\Calls\Resource1\Calls\History\Get\HangupSource;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallLog extends DTO
{
    public string $answerTime;

    #[Length(max: 128)]
    public string $callId;

    public Strings $callsConfigurationIds;

    public Strings $conferenceIds;

    public StringMap $customData;

    #[Length(max: 128)]
    public string $dialogId;

    public CallDirection $direction;

    public int $duration;

    public string $endTime;

    #[Required]
    public CallEndpoint $endpoint;

    public ErrorCodeInfo $errorCode;

    public string $externalId;

    public string $from;

    public HangupSource $hangupSource;

    public bool $hasCameraVideo;

    public bool $hasScreenshareVideo;

    public MachineDetectionProperties $machineDetection;

    #[Length(max: 128)]
    public string $parentCallId;

    public Platform $platform;

    public int $ringDuration;

    public string $sender;

    public string $startTime;

    public CallState $state;

    public string $to;
}
