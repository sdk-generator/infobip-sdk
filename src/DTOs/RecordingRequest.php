<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RecordingRequest extends DTO
{
    public bool $beep;

    public StringMap $customData;

    public string $filePrefix;

    #[Format('int32')]
    public int $maxDuration;

    #[Format('int32')]
    public int $maxSilence;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
