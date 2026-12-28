<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Collections\LineOa\Resource1\Logs\Get\SpanArray;
use \InfobipSDK\DTOs\{CameraAction, CameraRollAction, DatetimePickerAction, LocationAction};
use \InfobipSDK\Enums\{Gravity, LineAlignment, Size, Spacing, Weight};
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class Text extends DTO
{
    #[Required]
    public ComponentType $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    public LineAlignment $align;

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
