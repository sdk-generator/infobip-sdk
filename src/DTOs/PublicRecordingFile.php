<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{FileFormat, SftpUploadStatus};
use \InfobipSDK\Enums\Calls\Resource1\Conferences\History\Get\RecordingFileLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicRecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    #[Required]
    public FileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    #[Required]
    public string $name;

    public SftpUploadStatus $sftpUploadStatus;

    public int $size;

    public string $startTime;
}
