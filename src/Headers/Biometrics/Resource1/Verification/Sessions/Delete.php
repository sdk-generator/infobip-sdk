<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Biometrics\Resource1\Verification\Sessions;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('X-Session-Id'), Required]
    public string $XSessionId;
}
