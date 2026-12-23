<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecPushConfigurationRequest extends DTO
{
    public N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecAndroidPushNotificationConfig $android;

    public N4f883ab7a2c1db442b6865996e0e9f08b46ee1927d7a2c7d45b090008604a1ecIosPushNotificationConfig $ios;

    public string $name;
}
