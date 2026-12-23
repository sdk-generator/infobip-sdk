<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class AuthorizeNumberVerifyResponse302Headers extends Headers
{
    public string $Location;

    #[Wire('x-correlator')]
    public string $xCorrelator;
}
