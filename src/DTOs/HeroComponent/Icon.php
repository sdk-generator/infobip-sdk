<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\HeroComponent;

use \InfobipSDK\Enums\{Size, Spacing, TextPosition};
use \InfobipSDK\Enums\HeroComponent\ComponentType;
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

    public TextPosition $position;

    public Size $size;

    #[Required, Length(min: 1)]
    public string $url;
}
