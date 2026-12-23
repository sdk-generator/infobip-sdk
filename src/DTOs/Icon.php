<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType2, Position2};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Icon extends DTO
{
    public ComponentType2 $type;

    public string $aspectRatio;

    public string $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position2 $position;

    public string $size;

    #[Length(min: 1)]
    public string $url;
}
