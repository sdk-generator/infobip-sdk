<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{BubbleDirection, BubbleSize, LineNotificationContainerType};
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class BubbleContainer2 extends DTO
{
    #[Required]
    public LineNotificationContainerType $type;

    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    public CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $action;

    public Box2 $body;

    public BubbleDirection $direction;

    public Box2 $footer;

    public Box2 $header;

    public HeroComponent $hero;

    public BubbleSize $size;

    public ContainerStyle $styles;
}
