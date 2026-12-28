<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Rcs\Resource1\Senders\BySenderName\TestNumbers\ByTestNumber;

use \SDKRuntime\Request\UriParams;

final class Refresh extends UriParams
{
    public string $senderName;

    public string $testNumber;
}
