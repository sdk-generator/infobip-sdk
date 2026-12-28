<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Camara\NumberVerification\V0\Authorize\Get;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response302 extends Headers
{
    public string $Location;

    #[Wire('x-correlator')]
    public string $xCorrelator;
}
