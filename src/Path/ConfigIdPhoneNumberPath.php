<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ConfigIdPhoneNumberPath extends UriParams
{
    #[Required, Length(min: 32, max: 32)]
    public string $configId;

    #[Required]
    public string $phoneNumber;
}
