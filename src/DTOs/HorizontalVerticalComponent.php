<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ComponentType4;
use \SDKRuntime\Models\DTO;

final class HorizontalVerticalComponent extends DTO
{
    public ComponentType4 $type;
}
