<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8CloudType,
    N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8OperatingSystem
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8PushApiInstanceSystemData extends DTO
{
    #[ResponseOnly]
    public string $appVersion;

    #[ResponseOnly]
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8CloudType $cloudType;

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
    public N0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8OperatingSystem $os;

    #[ResponseOnly]
    public string $osLanguage;

    #[ResponseOnly]
    public string $osVersion;

    public bool $registrationEnabled;

    #[ResponseOnly]
    public string $sdkVersion;
}
