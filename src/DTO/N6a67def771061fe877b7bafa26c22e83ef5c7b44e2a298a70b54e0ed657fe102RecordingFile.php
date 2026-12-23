<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{
    N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eRecordingFileLocation,
    N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eFileFormat
};
use \SDKRuntime\Models\DTO;

final class N6a67def771061fe877b7bafa26c22e83ef5c7b44e2a298a70b54e0ed657fe102RecordingFile extends DTO
{
    public string $creationTime;

    public StringMap $customData;

    public int $duration;

    public string $endTime;

    public N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eFileFormat $fileFormat;

    public string $id;

    public N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eRecordingFileLocation $location;

    public string $name;

    public int $size;

    public string $startTime;
}
