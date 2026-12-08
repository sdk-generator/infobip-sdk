<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\NumberRegistration\Resource1\Brands\ByBrandId;

final class Put extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'X-Resource-Request-Id' => 'XResourceRequestId',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-Resource-Request-Id' => 'XResourceRequestId',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XResourceRequestId' => 'X-Resource-Request-Id',
    ];

    public ?string $XResourceRequestId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $XResourceRequestId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($XResourceRequestId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XResourceRequestId = $XResourceRequestId;
        }
        $this->validateLevel('request');
    }
}
