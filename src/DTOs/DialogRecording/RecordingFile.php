<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\DialogRecording;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{FileFileFormat, SftpUploadStatus};
use \InfobipSDK\Enums\PublicRecordingFile\RecordingFileLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $endTime;

    public string $expirationTime;

    #[Required]
    public FileFileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    public StringMap $multichannelMappingData;

    #[Required]
    public string $name;

    public SftpUploadStatus $sftpUploadStatus;

    public int $size;

    public string $startTime;
}
