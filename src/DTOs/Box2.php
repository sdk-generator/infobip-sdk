<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Box2Contents;
use \InfobipSDK\Enums\{BorderWidth, BoxLayout, ComponentType3, Position2, Spacing};
use \SDKRuntime\Attributes\{Discriminator, Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class Box2 extends DTO
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $action;

    public string $backgroundColor;

    public string $borderColor;

    public BorderWidth $borderWidth;

    #[Required, Items(min: 1)]
    public Box2Contents $contents;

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

    public Position2 $position;

    public Spacing $spacing;

    #[Required]
    public ComponentType3 $type;

    public string $width;
}
