<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ExecutionMode;
use \SDKRuntime\Models\DTO;

final class SyncMachineDetectionMode extends DTO
{
    public ExecutionMode $type;
}
