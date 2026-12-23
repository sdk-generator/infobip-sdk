<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonsLineTemplatePayloadActions;
use \InfobipSDK\Enums\{AspectRatio, ImageSize, LineTemplatePayloadType};
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ButtonsLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Items(min: 1, max: 4)]
    public ButtonsLineTemplatePayloadActions $actions;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $defaultAction;

    public AspectRatio $imageAspectRatio;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $imageBackgroundColor;

    public ImageSize $imageSize;

    #[Length(min: 0, max: 160)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
