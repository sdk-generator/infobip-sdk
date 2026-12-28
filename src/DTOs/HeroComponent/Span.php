<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\HeroComponent;

use \InfobipSDK\Enums\{Size, TextDecoration, TextPosition, TextStyle, Weight};
use \InfobipSDK\Enums\HeroComponent\ComponentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Span extends DTO
{
    #[Required]
    public ComponentType $type;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public TextDecoration $decoration;

    public TextPosition $position;

    public Size $size;

    public TextStyle $style;

    #[Required, Length(min: 1)]
    public string $text;

    public Weight $weight;
}
