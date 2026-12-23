<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class RecordingFailedProperties extends DTO
{
    public string $reason;

    public StringMap $recordingCustomData;
}
