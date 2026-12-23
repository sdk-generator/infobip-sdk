<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    MachineDetectionAdvancedOnDetecting, MachineDetectionAdvancedOnHumanDetected,
    MachineDetectionAdvancedOnMachineDetected, MachineDetectionAdvancedOnTimeout
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MachineDetectionAdvanced extends DTO
{
    #[Required]
    public bool $answeringMachineDetection;

    public MachineDetectionAdvancedOnDetecting $onDetecting;

    public MachineDetectionAdvancedOnHumanDetected $onHumanDetected;

    #[Required]
    public MachineDetectionAdvancedOnMachineDetected $onMachineDetected;

    public MachineDetectionAdvancedOnTimeout $onTimeout;

    public AnsweringMachineDetectionOptions $options;
}
