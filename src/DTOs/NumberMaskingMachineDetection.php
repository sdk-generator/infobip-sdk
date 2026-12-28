<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ExecutionMode;
use \SDKRuntime\Models\DTO;

final class NumberMaskingMachineDetection extends DTO
{
    public float $detectionTime;

    public bool $enabled;

    public ExecutionMode $executionMode;

    public bool $hangupOnMachineDetection;
}
