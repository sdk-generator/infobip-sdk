<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingChannels, RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRecordingRequest2 extends DTO
{
    public RecordingChannels $channels;

    public StringMap $customData;

    public string $filePrefix;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
