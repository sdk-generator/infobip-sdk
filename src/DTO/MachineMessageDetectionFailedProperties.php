<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class MachineMessageDetectionFailedProperties extends DTO
{
    public StringMap $customData;

    public string $reason;
}
