<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StartRecordingRecordingStatusCallbackEvents;
use \SDKRuntime\Attributes\{Schema, Wire};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"recordingStatusCallbackEvents":{"uniqueItems":true}}}')]
final class StartRecording extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'startRecording';

    public bool $playBeep;

    public StartRecordingRecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;
}
