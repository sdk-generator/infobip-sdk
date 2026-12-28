<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Email\Resource1\Content;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('X-Content-Id'), Required]
    public string $XContentId;

    #[Wire('X-Media-Type'), Required]
    public string $XMediaType;

    #[Wire('X-Validity-Period-Minutes')]
    public string $XValidityPeriodMinutes;
}
