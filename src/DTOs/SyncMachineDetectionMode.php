<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MachineDetectionModeType;
use \SDKRuntime\Models\DTO;

final class SyncMachineDetectionMode extends DTO
{
    public MachineDetectionModeType $type;
}
