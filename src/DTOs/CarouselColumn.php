<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselColumnActions;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselColumn extends DTO
{
    #[Required, Items(min: 1, max: 3)]
    public CarouselColumnActions $actions;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $defaultAction;

    public string $imageBackgroundColor;

    #[Required, Length(min: 0, max: 120)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
