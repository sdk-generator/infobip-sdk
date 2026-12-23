<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageCarouselColumn extends DTO
{
    #[Discriminator('type', ['CAMERA' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction::class, 'CAMERAROLL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction::class, 'DATETIMEPICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction::class, 'MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction::class, 'POSTBACK' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction::class]), Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction $action;

    #[Required, Length(min: 0, max: 1000)]
    public string $imageUrl;
}
