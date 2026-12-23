<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class XResourceRequestIdHeaders extends Headers
{
    #[Wire('X-Resource-Request-Id')]
    public string $XResourceRequestId;
}
