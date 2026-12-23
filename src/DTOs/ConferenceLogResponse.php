<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConferenceLogResponseSessions;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ConferenceLogResponse extends DTO
{
    #[Length(max: 128)]
    public string $conferenceId;

    public int $duration;

    public string $endTime;

    public ErrorCodeInfo $errorCode;

    public string $name;

    public Platform2 $platform;

    public ConferenceRecordingLog $recording;

    public ConferenceLogResponseSessions $sessions;

    public string $startTime;
}
