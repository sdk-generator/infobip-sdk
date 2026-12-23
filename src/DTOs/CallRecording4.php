<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecording4Files;
use \InfobipSDK\Enums\{CallDirection, RecordingStatus2};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallRecording4 extends DTO
{
    public string $applicationId;

    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public CallDirection $direction;

    public string $endTime;

    #[Required]
    public CallEndpoint $endpoint;

    public CallRecording4Files $files;

    public string $reason;

    public string $startTime;

    public RecordingStatus2 $status;
}
