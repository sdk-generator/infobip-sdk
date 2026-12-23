<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PublicConferenceRecordingCallRecordings, PublicConferenceRecordingComposedFiles};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PublicConferenceRecording extends DTO
{
    public PublicConferenceRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public PublicConferenceRecordingComposedFiles $composedFiles;

    #[Length(max: 128)]
    public string $conferenceId;

    public string $conferenceName;

    public string $endTime;

    public Platform2 $platform;

    public string $startTime;
}
