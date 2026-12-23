<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Alignment,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5AspectMode,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Gravity,
    N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentImageSize,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentType,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing
};
use \SDKRuntime\Attributes\{Discriminator, Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineImage extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentType $type;

    #[Discriminator('type', ['CAMERA' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction::class, 'CAMERAROLL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction::class, 'DATETIMEPICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction::class, 'MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction::class, 'POSTBACK' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction $action;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Alignment $align;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5AspectMode $aspectMode;

    public string $aspectRatio;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $backgroundColor;

    #[Format('int32'), Range(min: 0, max: 10)]
    public int $flex;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Gravity $gravity;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Spacing $margin;

    public string $offsetBottom;

    public string $offsetEnd;

    public string $offsetStart;

    public string $offsetTop;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Position $position;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ComponentImageSize $size;

    #[Length(min: 1)]
    public string $url;
}
