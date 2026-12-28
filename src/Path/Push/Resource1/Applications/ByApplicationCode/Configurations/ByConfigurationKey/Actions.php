<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey;

use \SDKRuntime\Request\UriParams;

final class Actions extends UriParams
{
    public string $applicationCode;

    public string $configurationKey;
}
