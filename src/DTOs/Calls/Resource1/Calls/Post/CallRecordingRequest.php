<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Calls\Post;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingChannels, RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CallRecordingRequest extends DTO
{
    public RecordingChannels $channels;

    public StringMap $customData;

    public string $filePrefix;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
