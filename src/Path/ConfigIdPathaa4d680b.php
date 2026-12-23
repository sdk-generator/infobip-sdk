<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ConfigIdPathaa4d680b extends UriParams
{
    #[Required, Length(min: 32, max: 32)]
    public string $configId;
}
