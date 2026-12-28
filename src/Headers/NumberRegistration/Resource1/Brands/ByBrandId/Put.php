<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\NumberRegistration\Resource1\Brands\ByBrandId;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Put extends Headers
{
    #[Wire('X-Resource-Request-Id')]
    public string $XResourceRequestId;
}
