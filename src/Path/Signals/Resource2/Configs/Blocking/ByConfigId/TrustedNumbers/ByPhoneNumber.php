<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Signals\Resource2\Configs\Blocking\ByConfigId\TrustedNumbers;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPhoneNumber extends UriParams
{
    #[Length(min: 32, max: 32)]
    public string $configId;

    public string $phoneNumber;
}
