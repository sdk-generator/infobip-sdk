<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Gravity, LineOaHeight, Spacing, Style};
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ButtonComponent extends DTO
{
    public ComponentType $type;

    #[Discriminator('type', ['MESSAGE' => MessageButtonAction::class, 'POSTBACK' => PostbackButtonAction::class, 'URI' => UriButtonAction::class]), Required]
    public MessageButtonAction|PostbackButtonAction|UriButtonAction $action;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public LineOaHeight $height;

    public Spacing $margin;

    public Style $style;
}
