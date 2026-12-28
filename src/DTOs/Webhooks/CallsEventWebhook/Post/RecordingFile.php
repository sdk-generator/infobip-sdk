<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\CallsEventWebhook\Post;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{FileFormat, SftpUploadStatus};
use \InfobipSDK\Enums\Calls\Resource1\Conferences\History\Get\RecordingFileLocation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public int $duration;

    public string $endTime;

    public string $expirationTime;

    #[Required]
    public FileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    public StringMap $multichannelMappingData;

    #[Required]
    public string $name;

    public SftpUploadStatus $sftpUploadStatus;

    public int $size;

    public string $startTime;
}
