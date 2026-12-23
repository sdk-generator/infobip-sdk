<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{FileFormat2, RecordingFileLocation2};
use \SDKRuntime\Models\DTO;

final class RecordingFile2 extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public FileFormat2 $fileFormat;

    public string $id;

    public RecordingFileLocation2 $location;

    public string $name;

    public int $size;

    public string $startTime;
}
