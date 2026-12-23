<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ConfigurationKeyNumberKeyPath extends UriParams
{
    #[Required]
    public string $configurationKey;

    #[Required]
    public string $numberKey;
}
