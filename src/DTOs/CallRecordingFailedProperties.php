<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class CallRecordingFailedProperties extends DTO
{
    public string $fileId;

    public string $reason;

    public StringMap $recordingCustomData;
}
