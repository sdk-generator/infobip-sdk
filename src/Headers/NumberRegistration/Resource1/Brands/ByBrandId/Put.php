<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\NumberRegistration\Resource1\Brands\ByBrandId;

final class Put extends \SDKGenerator\Runtime\Headers
{
    #[\SDKGenerator\Runtime\Wire('X-Resource-Request-Id')]
    public ?string $XResourceRequestId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $XResourceRequestId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($XResourceRequestId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XResourceRequestId = $XResourceRequestId;
        }
        $this->validateLevel('request');
    }
}
