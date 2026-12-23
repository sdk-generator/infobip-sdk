<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselColumnActions;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselColumn extends DTO
{
    #[Required, Items(min: 1, max: 3)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CarouselColumnActions $actions;

    #[Discriminator('type', ['CAMERA' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction::class, 'CAMERAROLL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction::class, 'DATETIMEPICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction::class, 'MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction::class, 'POSTBACK' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction $defaultAction;

    public string $imageBackgroundColor;

    #[Required, Length(min: 0, max: 120)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
