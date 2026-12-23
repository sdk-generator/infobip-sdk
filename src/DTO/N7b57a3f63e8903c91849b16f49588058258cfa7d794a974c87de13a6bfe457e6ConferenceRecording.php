<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6ConferenceRecordingCallRecordings,
    N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6ConferenceRecordingComposedFiles
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6ConferenceRecording extends DTO
{
    public string $applicationId;

    public N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6ConferenceRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public N7b57a3f63e8903c91849b16f49588058258cfa7d794a974c87de13a6bfe457e6ConferenceRecordingComposedFiles $composedFiles;

    #[Length(max: 128)]
    public string $conferenceId;

    public string $conferenceName;

    public string $endTime;

    public string $startTime;
}
