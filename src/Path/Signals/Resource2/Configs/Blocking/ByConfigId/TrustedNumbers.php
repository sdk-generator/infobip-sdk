<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Signals\Resource2\Configs\Blocking\ByConfigId;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class TrustedNumbers extends UriParams
{
    #[Length(min: 32, max: 32)]
    public string $configId;
}
