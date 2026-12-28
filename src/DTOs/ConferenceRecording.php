<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecordingReadyProperties\CallRecordingArray;
use \InfobipSDK\Collections\DialogRecording\RecordingFileArray;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ConferenceRecording extends DTO
{
    public string $applicationId;

    public CallRecordingArray $callRecordings;

    public string $callsConfigurationId;

    public RecordingFileArray $composedFiles;

    #[Length(max: 128)]
    public string $conferenceId;

    public string $conferenceName;

    public string $endTime;

    public string $startTime;
}
