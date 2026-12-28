<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webrtc\Resource1\Recordings\Get;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\ProcessedLocation;
use \InfobipSDK\Enums\Webrtc\Resource1\Files\Get\FileFormat;
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public FileFormat $fileFormat;

    public string $id;

    public ProcessedLocation $location;

    public string $name;

    public int $size;

    public string $startTime;
}
