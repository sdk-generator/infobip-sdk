<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ButtonsLineTemplatePayload\Actions;
use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{MessageAction, PostbackAction, UriAction};
use \InfobipSDK\Enums\{AspectRatio, LineTemplatePayloadType};
use \InfobipSDK\Enums\LineOa\Resource1\Logs\Get\ImageSize;
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ButtonsLineTemplatePayload extends DTO
{
    #[Required]
    public LineTemplatePayloadType $type;

    #[Required, Length(min: 1, max: 4)]
    public Actions $actions;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $defaultAction;

    public AspectRatio $imageAspectRatio;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $imageBackgroundColor;

    public ImageSize $imageSize;

    #[Required, Length(min: 0, max: 160)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
