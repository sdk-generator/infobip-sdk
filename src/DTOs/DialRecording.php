<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Collections\DialRecording\RecordingStatusCallbackEvents;
use \SDKRuntime\Models\DTO;

final class DialRecording extends DTO
{
    public StringMap $customData;

    public string $filePrefix;

    public RecordingComposition $recordingComposition;

    public RecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;
}
