<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RoleType;
use \SDKRuntime\Models\DTO;

final class MonitorRole extends DTO
{
    public RoleType $type;
}
