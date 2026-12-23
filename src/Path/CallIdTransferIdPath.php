<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CallIdTransferIdPath extends UriParams
{
    #[Required]
    public string $callId;

    #[Required]
    public string $transferId;
}
