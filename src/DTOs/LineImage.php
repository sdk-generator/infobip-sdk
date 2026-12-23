<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Alignment, AspectMode, ComponentImageSize, ComponentType3, Gravity, Position2, Spacing};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class LineImage extends DTO
{
    #[Required]
    public ComponentType3 $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $action;

    public Alignment $align;

    public AspectMode $aspectMode;

    public string $aspectRatio;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $backgroundColor;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public Gravity $gravity;

    public Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public Position2 $position;

    public ComponentImageSize $size;

    #[Length(min: 1)]
    public string $url;
}
