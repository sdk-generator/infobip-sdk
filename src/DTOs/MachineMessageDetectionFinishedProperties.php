<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\MachineMessageDetectionResult;
use \SDKRuntime\Models\DTO;

final class MachineMessageDetectionFinishedProperties extends DTO
{
    public StringMap $customData;

    public MachineMessageDetectionResult $detectionResult;
}
