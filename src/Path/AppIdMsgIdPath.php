<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AppIdMsgIdPath extends UriParams
{
    #[Required]
    public string $appId;

    #[Required]
    public string $msgId;
}
