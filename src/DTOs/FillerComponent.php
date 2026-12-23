<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ComponentType4;
use \SDKRuntime\Models\DTO;

final class FillerComponent extends DTO
{
    public ComponentType4 $type;
}
