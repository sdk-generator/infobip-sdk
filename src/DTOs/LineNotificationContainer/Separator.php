<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineNotificationContainer;

use \InfobipSDK\Enums\Image\ComponentType;
use \SDKRuntime\Models\DTO;

final class Separator extends DTO
{
    public ComponentType $type;

    public string $color;

    public string $margin;
}
