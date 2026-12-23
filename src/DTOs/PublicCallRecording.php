<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicCallRecordingFiles;
use \InfobipSDK\Enums\{CallDirection, RecordingStatus2};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PublicCallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public CallDirection $direction;

    public string $endTime;

    #[Required]
    public CallEndpoint $endpoint;

    public PublicCallRecordingFiles $files;

    public Platform2 $platform;

    public string $reason;

    public string $startTime;

    public RecordingStatus2 $status;
}
