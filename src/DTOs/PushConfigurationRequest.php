<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PushConfigurationRequest extends DTO
{
    public AndroidPushNotificationConfig $android;

    public IosPushNotificationConfig $ios;

    public string $name;
}
