<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DialogRecordingStoppedProperties extends DTO
{
    public string $endTime;

    public string $startTime;
}
