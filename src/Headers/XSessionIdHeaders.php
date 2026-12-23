<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class XSessionIdHeaders extends Headers
{
    #[Wire('X-Session-Id'), Required]
    public string $XSessionId;
}
