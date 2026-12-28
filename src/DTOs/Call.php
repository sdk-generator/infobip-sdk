<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\Enums\{CallDirection, CallState};
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class Call extends DTO
{
    public string $answerTime;

    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $conferenceId;

    public StringMap $customData;

    #[Length(max: 128)]
    public string $dialogId;

    public CallDirection $direction;

    public string $endTime;

    #[Required]
    public CallEndpoint $endpoint;

    public string $externalId;

    public string $from;

    #[Length(max: 128)]
    public string $id;

    public MachineDetectionProperties $machineDetection;

    public MediaProperties $media;

    #[Length(max: 128)]
    public string $parentCallId;

    public Platform $platform;

    #[Format('int32')]
    public int $ringDuration;

    public string $startTime;

    public CallState $state;

    public string $to;
}
