<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class SenderNameTestNumberPath extends UriParams
{
    #[Required]
    public string $senderName;

    #[Required]
    public string $testNumber;
}
