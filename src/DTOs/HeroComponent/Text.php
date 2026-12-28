<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\HeroComponent;

use \InfobipSDK\Collections\HeroComponent\SpanArray;
use \InfobipSDK\DTOs\{CameraAction, CameraRollAction, DatetimePickerAction, LocationAction};
use \InfobipSDK\DTOs\LineQuickReplyAction\{MessageAction, PostbackAction, UriAction};
use \InfobipSDK\Enums\{Gravity, Size, Spacing, TextAlignment, Weight};
use \InfobipSDK\Enums\HeroComponent\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Text extends DTO
{
    #[Required]
    public ComponentType $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    public TextAlignment $align;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $color;

    public SpanArray $contents;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Spacing $margin;

    #[Format('int32'), Range(min: 0)]
    public int $maxLines;

    public Size $size;

    public string $text;

    public Weight $weight;

    public bool $wrap;
}
