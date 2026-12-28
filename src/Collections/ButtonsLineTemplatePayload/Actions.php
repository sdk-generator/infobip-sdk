<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ButtonsLineTemplatePayload;

use \InfobipSDK\DTOs\{CameraAction, CameraRollAction, DatetimePickerAction, LocationAction};
use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{MessageAction, PostbackAction, UriAction};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('type', ['CAMERA' => CameraAction::class, 'CAMERAROLL' => CameraRollAction::class, 'DATETIMEPICKER' => DatetimePickerAction::class, 'LOCATION' => LocationAction::class, 'MESSAGE' => MessageAction::class, 'POSTBACK' => PostbackAction::class, 'URI' => UriAction::class])]
    protected CameraAction|CameraRollAction|DatetimePickerAction|LocationAction|MessageAction|PostbackAction|UriAction $type;
}
