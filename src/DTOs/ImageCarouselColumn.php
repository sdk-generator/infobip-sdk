<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{MessageAction, PostbackAction, UriAction};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageCarouselColumn extends DTO
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class]), Required]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    #[Required, Length(min: 0, max: 1000)]
    public string $imageUrl;
}
