<?php
declare(strict_types=1);

namespace InfobipSDK\Headers\Camara\NumberVerification\V2\DevicePhoneNumber;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('X-Correlator')]
    public string $XCorrelator;
}
