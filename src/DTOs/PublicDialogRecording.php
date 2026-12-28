<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PublicCallRecordingArray, PublicRecordingFileArray};
use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PublicDialogRecording extends DTO
{
    public PublicCallRecordingArray $callRecordings;

    public string $callsConfigurationId;

    public PublicRecordingFileArray $composedFiles;

    #[Length(max: 128)]
    public string $dialogId;

    public string $endTime;

    public Platform $platform;

    public string $startTime;
}
