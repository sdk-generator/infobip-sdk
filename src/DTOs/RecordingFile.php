<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingFileFileFormat, RecordingFileLocation2};
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public RecordingFileFileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation2 $location;

    public string $name;

    public int $size;

    public string $startTime;
}
