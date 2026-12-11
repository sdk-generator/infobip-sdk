<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Camara\NumberVerification\V2\Verify;

final class Post extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('X-Correlator')]
    public ?string $XCorrelator;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $XCorrelator = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($XCorrelator !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XCorrelator = $XCorrelator;
        }
        $this->validateLevel('request');
    }
}
