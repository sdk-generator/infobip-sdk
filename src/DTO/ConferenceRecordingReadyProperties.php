<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConferenceRecordingReadyProperties extends DTO
{
    public ConferenceRecording $recording;
}
