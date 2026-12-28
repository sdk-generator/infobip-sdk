<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Container;

use \InfobipSDK\DTOs\{
    CameraAction, CameraRollAction, ContainerStyle, DatetimePickerAction, HeroComponent, LocationAction
};
use \InfobipSDK\DTOs\HeroComponent\Box;
use \InfobipSDK\DTOs\LineQuickReplyAction\{MessageAction, PostbackAction, UriAction};
use \InfobipSDK\Enums\{BubbleSize, ContainerDirection, ContainerType};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class BubbleContainer extends DTO
{
    #[Required]
    public ContainerType $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $action;

    public Box $body;

    public ContainerDirection $direction;

    public Box $footer;

    public Box $header;

    public HeroComponent $hero;

    public BubbleSize $size;

    public ContainerStyle $styles;
}
