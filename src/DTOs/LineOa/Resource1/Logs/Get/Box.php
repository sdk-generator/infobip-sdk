<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \InfobipSDK\Collections\LineOa\Resource1\Logs\Get\Box\Contents;
use \InfobipSDK\DTOs\{CameraAction, CameraRollAction, DatetimePickerAction, LocationAction};
use \InfobipSDK\Enums\{BorderWidth, BoxLayout, Position, Spacing};
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ComponentType;
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Box extends DTO
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    public string $backgroundColor;

    public string $borderColor;

    public BorderWidth $borderWidth;

    #[Required, Length(min: 1)]
    public Contents $contents;

    public Spacing $cornerRadius;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public string $height;

    #[Required]
    public BoxLayout $layout;

    public Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public string $paddingAll;

    public string $paddingBottom;

    public string $paddingEnd;

    public string $paddingStart;

    public string $paddingTop;

    public Position $position;

    public Spacing $spacing;

    #[Required]
    public ComponentType $type;

    public string $width;
}
