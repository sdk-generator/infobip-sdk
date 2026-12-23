<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ButtonsLineTemplatePayloadActions;
use \InfobipSDK\Enums\{
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59AspectRatio,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageSize,
    N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType
};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ButtonsLineTemplatePayload extends DTO
{
    #[Required]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LineTemplatePayloadType $type;

    #[Items(min: 1, max: 4)]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ButtonsLineTemplatePayloadActions $actions;

    #[Discriminator('type', ['CAMERA' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction::class, 'CAMERAROLL' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction::class, 'DATETIMEPICKER' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction::class, 'LOCATION' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction::class, 'MESSAGE' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction::class, 'POSTBACK' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction::class, 'URI' => N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction::class])]
    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59CameraRollAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DatetimePickerAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59LocationAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59PostbackAction|N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59UriAction $defaultAction;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59AspectRatio $imageAspectRatio;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $imageBackgroundColor;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59ImageSize $imageSize;

    #[Length(min: 0, max: 160)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
