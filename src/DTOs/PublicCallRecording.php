<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicRecordingFileArray;
use \InfobipSDK\DTOs\CallRequest\Platform;
use \InfobipSDK\Enums\CallDirection;
use \InfobipSDK\Enums\PublicCallRecording\RecordingStatus;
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

    public PublicRecordingFileArray $files;

    public Platform $platform;

    public string $reason;

    public string $startTime;

    public RecordingStatus $status;
}
