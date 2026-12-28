<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \InfobipSDK\Enums\{TextDecoration, TextStyle, Weight};
use \InfobipSDK\Enums\Line\Resource1\Messages\Post\ComponentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Span extends DTO
{
    public ComponentType $type;

    public string $color;

    public TextDecoration $decoration;

    public string $size;

    public TextStyle $style;

    #[Required, Length(min: 1)]
    public string $text;

    public Weight $weight;
}
