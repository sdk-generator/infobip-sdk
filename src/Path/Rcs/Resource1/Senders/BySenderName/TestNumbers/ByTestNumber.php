<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Rcs\Resource1\Senders\BySenderName\TestNumbers;

use \SDKRuntime\Request\UriParams;

final class ByTestNumber extends UriParams
{
    public string $senderName;

    public string $testNumber;
}
