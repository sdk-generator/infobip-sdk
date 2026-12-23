<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{ConferenceRecordingLogCallRecordings, ConferenceRecordingLogComposedFiles};
use \SDKRuntime\Models\DTO;

final class ConferenceRecordingLog extends DTO
{
    public ConferenceRecordingLogCallRecordings $callRecordings;

    public ConferenceRecordingLogComposedFiles $composedFiles;
}
