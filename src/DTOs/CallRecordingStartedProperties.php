<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\RecordingType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CallRecordingStartedProperties extends DTO
{
    public bool $beep;

    public StringMap $customData;

    public string $fileId;

    public string $filePrefix;

    #[Format('int32')]
    public int $maxDuration;

    #[Format('int32')]
    public int $maxSilence;

    public RecordingType $recordingType;
}
