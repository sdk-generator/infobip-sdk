<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BoxContents;
use \InfobipSDK\Enums\{
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BorderWidth,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentType,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing
};
use \SDKRuntime\Attributes\{Discriminator, Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Box extends DTO
{
    #[Discriminator('type', ['CAMERA' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction::class, 'CAMERAROLL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction::class, 'DATETIMEPICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction::class, 'MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction::class, 'POSTBACK' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction $action;

    public string $backgroundColor;

    public string $borderColor;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BorderWidth $borderWidth;

    #[Required, Items(min: 1)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59BoxContents $contents;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $cornerRadius;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public string $height;

    #[Required]
    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5BoxLayout $layout;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public string $paddingAll;

    public string $paddingBottom;

    public string $paddingEnd;

    public string $paddingStart;

    public string $paddingTop;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position $position;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $spacing;

    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentType $type;

    public string $width;
}
