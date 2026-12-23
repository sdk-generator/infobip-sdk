<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{NumberMap, StringMap};
use \InfobipSDK\Enums\MachineDetectionResult2;
use \SDKRuntime\Models\DTO;

final class MachineDetectionProperties extends DTO
{
    public NumberMap $confidenceRating;

    public StringMap $customData;

    public MachineDetectionResult2 $detectionResult;
}
