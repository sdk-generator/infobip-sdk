<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MachineDetectionModeType;
use \SDKRuntime\Models\DTO;

final class SyncMachineDetectionMode extends DTO
{
    public MachineDetectionModeType $type;
}
