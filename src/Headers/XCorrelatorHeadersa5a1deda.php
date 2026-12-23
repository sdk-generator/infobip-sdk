<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class XCorrelatorHeadersa5a1deda extends Headers
{
    #[Wire('X-Correlator')]
    public string $XCorrelator;
}
