<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102CallRecordingFiles;
use \InfobipSDK\Enums\{
    N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingStatus
};
use \SDKRuntime\Models\DTO;

final class N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102CallRecording extends DTO
{
    public string $callId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aCallDirection $direction;

    public string $endpoint;

    public N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102CallRecordingFiles $files;

    public N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102Platform $platform;

    public string $reason;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RecordingStatus $status;
}
