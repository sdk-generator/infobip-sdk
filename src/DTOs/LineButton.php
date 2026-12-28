<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineQuickReplyAction\{MessageAction, PostbackAction, UriAction};
use \InfobipSDK\Enums\{Gravity, LineButtonHeight, Spacing, Style, TextPosition};
use \InfobipSDK\Enums\HeroComponent\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class LineButton extends DTO
{
    #[Required]
    public ComponentType $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class]), Required]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public LineButtonHeight $height;

    public Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public TextPosition $position;

    public Style $style;
}
