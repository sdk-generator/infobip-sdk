<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Models\DTO;

final class Component extends DTO
{
    public ComponentType $type;
}
