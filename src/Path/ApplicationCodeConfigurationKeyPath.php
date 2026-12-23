<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ApplicationCodeConfigurationKeyPath extends UriParams
{
    #[Required]
    public string $applicationCode;

    #[Required]
    public string $configurationKey;
}
