<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Alignment, ComponentType4, Gravity, Size, Spacing, Weight};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class TextComponent extends DTO
{
    public ComponentType4 $type;

    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    public Alignment $align;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Spacing $margin;

    #[Format('int32'), Range(min: 0)]
    public int $maxLines;

    public Size $size;

    #[Length(min: 1)]
    public string $text;

    public Weight $weight;

    public bool $wrap;
}
