<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConferenceRecordingStoppedProperties extends DTO
{
    public string $endTime;

    public string $startTime;
}
