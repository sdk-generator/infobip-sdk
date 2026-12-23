<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType3, Position2, Size, TextDecoration, TextStyle, Weight};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Span2 extends DTO
{
    #[Required]
    public ComponentType3 $type;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public TextDecoration $decoration;

    public Position2 $position;

    public Size $size;

    public TextStyle $style;

    #[Length(min: 1)]
    public string $text;

    public Weight $weight;
}
