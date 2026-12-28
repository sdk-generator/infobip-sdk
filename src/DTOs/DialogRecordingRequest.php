<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DialogRecordingRequest extends DTO
{
    public StringMap $customData;

    public DialogRecordingComposition $dialogComposition;

    public string $filePrefix;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
