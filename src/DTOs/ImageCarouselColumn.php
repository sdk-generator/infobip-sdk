<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class ImageCarouselColumn extends DTO
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class]), Required]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $action;

    #[Required, Length(min: 0, max: 1000)]
    public string $imageUrl;
}
