<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\NumberRegistration\Resource1\Campaigns;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('X-Resource-Request-Id')]
    public string $XResourceRequestId;
}
