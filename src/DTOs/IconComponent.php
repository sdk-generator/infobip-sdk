<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Size, Spacing};
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IconComponent extends DTO
{
    public ComponentType $type;

    public string $aspectRatio;

    public Spacing $margin;

    public Size $size;

    #[Required, Length(min: 1)]
    public string $url;
}
