<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{CloudType, OperatingSystem};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class PushApiInstanceSystemData extends DTO
{
    #[ResponseOnly]
    public string $appVersion;

    #[ResponseOnly]
    public CloudType $cloudType;

    #[ResponseOnly]
    public string $deviceManufacturer;

    #[ResponseOnly]
    public string $deviceModel;

    #[ResponseOnly]
    public string $deviceName;

    #[ResponseOnly]
    public bool $deviceSecure;

    #[ResponseOnly]
    public string $deviceTimezoneOffset;

    #[ResponseOnly]
    public bool $geofencingSdk;

    #[ResponseOnly]
    public bool $notificationsEnabled;

    #[ResponseOnly]
    public OperatingSystem $os;

    #[ResponseOnly]
    public string $osLanguage;

    #[ResponseOnly]
    public string $osVersion;

    public bool $registrationEnabled;

    #[ResponseOnly]
    public string $sdkVersion;
}
