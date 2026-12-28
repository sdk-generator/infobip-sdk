<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Numbers\Resource2\Numbers\ByNumberKey\Mms;

use \SDKRuntime\Request\UriParams;

final class ByConfigurationKey extends UriParams
{
    public string $configurationKey;

    public string $numberKey;
}
