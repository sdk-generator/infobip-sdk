<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineMessageDetectionResult;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineMessageDetectionFinishedProperties extends DTO
{
    public StringMap $customData;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611MachineMessageDetectionResult $detectionResult;
}
