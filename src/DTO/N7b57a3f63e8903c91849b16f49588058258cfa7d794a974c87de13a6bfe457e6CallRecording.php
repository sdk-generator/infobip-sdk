<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6CallRecordingFiles;
use \InfobipSDK\Enums\{
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingStatus
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6CallRecording extends DTO
{
    public string $applicationId;

    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    public string $endTime;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallEndpoint $endpoint;

    public N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6CallRecordingFiles $files;

    public string $reason;

    public string $startTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingStatus $status;
}
