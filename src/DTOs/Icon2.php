<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType3, Position2, Size, Spacing};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Icon2 extends DTO
{
    #[Required]
    public ComponentType3 $type;

    public string $aspectRatio;

    public Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position2 $position;

    public Size $size;

    #[Length(min: 1)]
    public string $url;
}
