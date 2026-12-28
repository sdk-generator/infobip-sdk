<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{FileFileFormat, SftpUploadStatus};
use \InfobipSDK\Enums\PublicRecordingFile\RecordingFileLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicRecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    #[Required]
    public FileFileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    #[Required]
    public string $name;

    public SftpUploadStatus $sftpUploadStatus;

    public int $size;

    public string $startTime;
}
