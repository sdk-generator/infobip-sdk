<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ConferenceRecordingCallRecordings, ConferenceRecordingComposedFiles};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ConferenceRecording extends DTO
{
    public string $applicationId;

    public ConferenceRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public ConferenceRecordingComposedFiles $composedFiles;

    #[Length(max: 128)]
    public string $conferenceId;

    public string $conferenceName;

    public string $endTime;

    public string $startTime;
}
