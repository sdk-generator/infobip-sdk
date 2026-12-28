<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Camara\NumberVerification\V2\Verify;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('X-Correlator')]
    public string $XCorrelator;
}
