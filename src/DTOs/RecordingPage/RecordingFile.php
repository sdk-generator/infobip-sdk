<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingPage;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\FileFileFormat;
use \InfobipSDK\Enums\RecordedFile\RecordingFileLocation;
use \SDKRuntime\Models\DTO;

final class RecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public FileFileFormat $fileFormat;

    public string $id;

    public RecordingFileLocation $location;

    public string $name;

    public int $size;

    public string $startTime;
}
