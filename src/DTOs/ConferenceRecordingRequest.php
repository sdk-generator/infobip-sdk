<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConferenceRecordingRequest extends DTO
{
    public ConferenceComposition $conferenceComposition;

    public StringMap $customData;

    public string $filePrefix;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
