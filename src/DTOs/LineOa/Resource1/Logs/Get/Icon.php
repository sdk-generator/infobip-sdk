<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Enums\{Position, Size, Spacing};
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Icon extends DTO
{
    #[Required]
    public ComponentType $type;

    public string $aspectRatio;

    public Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position $position;

    public Size $size;

    #[Required, Length(min: 1)]
    public string $url;
}
