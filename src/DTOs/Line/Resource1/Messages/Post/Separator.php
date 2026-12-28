<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Models\DTO;

final class Separator extends DTO
{
    public ComponentType $type;

    public string $color;

    public string $margin;
}
