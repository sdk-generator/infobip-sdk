<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{DialRecordingRecordingStatusCallbackEvents, StringMap};
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"recordingStatusCallbackEvents":{"uniqueItems":true}}}')]
final class DialRecording extends DTO
{
    public StringMap $customData;

    public string $filePrefix;

    public RecordingComposition $recordingComposition;

    public DialRecordingRecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;
}
