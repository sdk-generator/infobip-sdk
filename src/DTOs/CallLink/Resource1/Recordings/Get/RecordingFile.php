<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Recordings\Get;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\FileFormat;
use \InfobipSDK\Enums\Callrouting\Resource1\Recordings\Get\RecordingFileLocation;
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public FileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    public string $name;

    public int $size;

    public string $startTime;
}
