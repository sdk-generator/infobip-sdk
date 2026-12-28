<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions;

use \SDKRuntime\Request\UriParams;

final class ByActionKey extends UriParams
{
    public string $actionKey;

    public string $applicationCode;

    public string $configurationKey;
}
