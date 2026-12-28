<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StartRecording\RecordingStatusCallbackEvents;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class StartRecording extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'startRecording';

    public bool $playBeep;

    public RecordingStatusCallbackEvents $recordingStatusCallbackEvents;

    public CallbackUrl $recordingStatusCallbackUrl;
}
