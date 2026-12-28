<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations;

use \SDKRuntime\Request\UriParams;

final class ByConfigurationKey extends UriParams
{
    public string $applicationCode;

    public string $configurationKey;
}
