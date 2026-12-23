<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\RecordingType;
use \SDKRuntime\Models\DTO;

final class RecordingStartedProperties extends DTO
{
    public string $composedFileId;

    public bool $composition;

    public StringMap $customData;

    public string $filePrefix;

    public RecordingType $recordingType;
}
