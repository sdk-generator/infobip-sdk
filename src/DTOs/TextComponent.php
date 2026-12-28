<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Gravity, LineAlignment, Size, Spacing, Weight};
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class TextComponent extends DTO
{
    public ComponentType $type;

    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    public LineAlignment $align;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Spacing $margin;

    #[Format('int32'), Range(min: 0)]
    public int $maxLines;

    public Size $size;

    #[Required, Length(min: 1)]
    public string $text;

    public Weight $weight;

    public bool $wrap;
}
