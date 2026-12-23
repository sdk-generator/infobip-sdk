<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ComponentType4, Gravity, Height2, Spacing, Style};
use \SDKRuntime\Attributes\{Discriminator, Format, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class ButtonComponent extends DTO
{
    public ComponentType4 $type;

    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class])]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Height2 $height;

    public Spacing $margin;

    public Style $style;
}
