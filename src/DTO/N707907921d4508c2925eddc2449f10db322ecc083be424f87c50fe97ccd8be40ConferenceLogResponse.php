<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConferenceLogResponseSessions;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConferenceLogResponse extends DTO
{
    #[Length(max: 128)]
    public string $conferenceId;

    public int $duration;

    public string $endTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ErrorCodeInfo $errorCode;

    public string $name;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ConferenceRecordingLog $recording;

    public N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConferenceLogResponseSessions $sessions;

    public string $startTime;
}
