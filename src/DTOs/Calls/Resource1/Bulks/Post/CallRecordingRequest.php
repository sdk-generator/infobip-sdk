<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Bulks\Post;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\{RecordingChannels, RecordingType, VideoRecordingQuality};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CallRecordingRequest extends DTO
{
    public RecordingChannels $channels;

    public StringMap $customData;

    #[Pattern('^[a-zA-Z0-9_\\-]*$'), Length(min: 1, max: 214)]
    public string $filePrefix;

    #[Required]
    public RecordingType $recordingType;

    public VideoRecordingQuality $videoRecordingQuality;
}
