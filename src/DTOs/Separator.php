<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ComponentType2;
use \SDKRuntime\Models\DTO;

final class Separator extends DTO
{
    public ComponentType2 $type;

    public string $color;

    public string $margin;
}
