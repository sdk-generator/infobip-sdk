<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Models\DTO;

final class FillerComponent extends DTO
{
    public ComponentType $type;
}
