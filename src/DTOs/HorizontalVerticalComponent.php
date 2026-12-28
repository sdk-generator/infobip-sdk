<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ImageComponent\ComponentType;
use \SDKRuntime\Models\DTO;

final class HorizontalVerticalComponent extends DTO
{
    public ComponentType $type;
}
