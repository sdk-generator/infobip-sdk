<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Settings\Resource1\Accounts\ByAccountKey\ApiKeys;

use \SDKRuntime\Request\UriParams;

final class ByKey extends UriParams
{
    public string $accountKey;

    public string $key;
}
