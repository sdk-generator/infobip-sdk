<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Spacing;
use \InfobipSDK\Enums\ImageComponent\ComponentType;
use \SDKRuntime\Models\DTO;

final class SpacerComponent extends DTO
{
    public ComponentType $type;

    public Spacing $size;
}
