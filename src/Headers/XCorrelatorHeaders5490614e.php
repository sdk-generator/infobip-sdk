<?php
declare(strict_types=1);

namespace InfobipSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class XCorrelatorHeaders5490614e extends Headers
{
    #[Wire('X-Correlator')]
    public string $XCorrelator;
}
