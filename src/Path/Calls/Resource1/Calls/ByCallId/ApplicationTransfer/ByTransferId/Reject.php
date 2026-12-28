<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Calls\Resource1\Calls\ByCallId\ApplicationTransfer\ByTransferId;

use \SDKRuntime\Request\UriParams;

final class Reject extends UriParams
{
    public string $callId;

    public string $transferId;
}
