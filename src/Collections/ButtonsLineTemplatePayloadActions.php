<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    CameraAction, CameraRollAction, DatetimePickerAction, LocationAction, MessageAction2, PostbackAction2, UriAction2
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ButtonsLineTemplatePayloadActions extends TypedCollection
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction2::class, 'POSTBACK' => PostbackAction2::class, 'URI' => UriAction2::class])]
    protected CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction2|PostbackAction2|UriAction2 $type;
}
