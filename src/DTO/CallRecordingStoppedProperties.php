<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CallRecordingStoppedProperties extends DTO
{
    public string $endTime;

    public string $fileId;

    public string $startTime;
}
