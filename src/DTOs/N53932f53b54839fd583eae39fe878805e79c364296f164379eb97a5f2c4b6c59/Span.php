<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59;

/**
 * Span
 */
final class Span extends \InfobipSDK\DTOs\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59\Component
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const array VALIDATION = [
        'color' => [
            'pattern' => '^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$',
        ],
        'text' => [
            'minLength' => 1,
        ],
    ];

    /**
     * Font color. Use a hexadecimal color code.
     * Example: "#111111"
     */
    public string $color {
        set {
            $this->assigning('color', $value);
            $this->color = $value;
        }
    }
    public \InfobipSDK\Enums\TextDecorationEnum $decoration;
    public \InfobipSDK\Enums\Position\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Enum $position;
    public \InfobipSDK\Enums\SizeEnum $size;
    public \InfobipSDK\Enums\TextStyleEnum $style;
    /**
     * Text content of the span.
     * Example: "Hello"
     */
    public string $text {
        set {
            $this->assigning('text', $value);
            $this->text = $value;
        }
    }
    public \InfobipSDK\Enums\WeightEnum $weight;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'color' => is_string($value) ? $this->color = $value : parent::assignMember($name, $value),
            'decoration' => is_string($value) ? $this->decoration = \InfobipSDK\Enums\TextDecorationEnum::from($value) : parent::assignMember($name, $value),
            'position' => is_string($value) ? $this->position = \InfobipSDK\Enums\Position\N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Enum::from($value) : parent::assignMember($name, $value),
            'size' => is_string($value) ? $this->size = \InfobipSDK\Enums\SizeEnum::from($value) : parent::assignMember($name, $value),
            'style' => is_string($value) ? $this->style = \InfobipSDK\Enums\TextStyleEnum::from($value) : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            'weight' => is_string($value) ? $this->weight = \InfobipSDK\Enums\WeightEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
