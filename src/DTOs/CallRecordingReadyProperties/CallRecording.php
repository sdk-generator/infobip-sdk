<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallRecordingReadyProperties;

use \InfobipSDK\Collections\DialogRecording\RecordingFileArray;
use \InfobipSDK\DTOs\CallEndpoint;
use \InfobipSDK\Enums\CallDirection;
use \InfobipSDK\Enums\PublicCallRecording\RecordingStatus;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    public string $applicationId;

    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public CallDirection $direction;

    public string $endTime;

    #[Required]
    public CallEndpoint $endpoint;

    public RecordingFileArray $files;

    public string $reason;

    public string $startTime;

    public RecordingStatus $status;
}
