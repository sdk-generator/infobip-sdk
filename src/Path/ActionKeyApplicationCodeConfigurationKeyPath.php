<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ActionKeyApplicationCodeConfigurationKeyPath extends UriParams
{
    #[Required]
    public string $actionKey;

    #[Required]
    public string $applicationCode;

    #[Required]
    public string $configurationKey;
}
