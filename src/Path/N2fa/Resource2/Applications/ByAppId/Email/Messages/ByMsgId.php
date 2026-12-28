<?php
declare(strict_types=1);

namespace InfobipSDK\Path\N2fa\Resource2\Applications\ByAppId\Email\Messages;

use \SDKRuntime\Request\UriParams;

final class ByMsgId extends UriParams
{
    public string $appId;

    public string $msgId;
}
