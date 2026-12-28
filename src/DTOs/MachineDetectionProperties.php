<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NumberMap, StringMap};
use \InfobipSDK\Enums\DetectionResult;
use \SDKRuntime\Models\DTO;

final class MachineDetectionProperties extends DTO
{
    public NumberMap $confidenceRating;

    public StringMap $customData;

    public DetectionResult $detectionResult;
}
