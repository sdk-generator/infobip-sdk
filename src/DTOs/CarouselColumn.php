<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CarouselColumn\Actions;
use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{MessageAction, PostbackAction, UriAction};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class CarouselColumn extends DTO
{
    #[Required, Length(min: 1, max: 3)]
    public Actions $actions;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $defaultAction;

    public string $imageBackgroundColor;

    #[Required, Length(min: 0, max: 120)]
    public string $text;

    #[Length(min: 0, max: 1000)]
    public string $thumbnailImageUrl;

    #[Length(min: 0, max: 40)]
    public string $title;
}
