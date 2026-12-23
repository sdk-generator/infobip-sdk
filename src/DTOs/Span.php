<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType2, TextDecoration, TextStyle, Weight};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Span extends DTO
{
    public ComponentType2 $type;

    public string $color;

    public TextDecoration $decoration;

    public string $size;

    public TextStyle $style;

    #[Length(min: 1)]
    public string $text;

    public Weight $weight;
}
