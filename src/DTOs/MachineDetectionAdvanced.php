<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MachineDetectionAdvanced\{OnDetecting, OnHumanDetected, OnMachineDetected, OnTimeout};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MachineDetectionAdvanced extends DTO
{
    #[Required]
    public bool $answeringMachineDetection;

    public OnDetecting $onDetecting;

    public OnHumanDetected $onHumanDetected;

    #[Required]
    public OnMachineDetected $onMachineDetected;

    public OnTimeout $onTimeout;

    public AnsweringMachineDetectionOptions $options;
}
