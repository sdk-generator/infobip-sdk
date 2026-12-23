<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType4, Size, Spacing};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class IconComponent extends DTO
{
    public ComponentType4 $type;

    public string $aspectRatio;

    public Spacing $margin;

    public Size $size;

    #[Length(min: 1)]
    public string $url;
}
