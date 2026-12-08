<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Camara\NumberVerification\V0\Verify;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array OPERATION_FIELDS = [
        'header' => [
            'X-Correlator' => 'XCorrelator',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-Correlator' => 'XCorrelator',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XCorrelator' => 'X-Correlator',
    ];

    public ?string $XCorrelator;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $XCorrelator = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($XCorrelator !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XCorrelator = $XCorrelator;
        }
        $this->validateLevel('request');
    }
}
