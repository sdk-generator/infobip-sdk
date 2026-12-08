<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Biometrics\Resource1\Verification\Sessions;

final class Delete extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'XSessionId',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'X-Session-Id' => 'XSessionId',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-Session-Id' => 'XSessionId',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XSessionId' => 'X-Session-Id',
    ];

    public string $XSessionId;

    public function __construct(string $XSessionId)
    {
        $this->XSessionId = $XSessionId;
        $this->validateLevel('request');
    }
}
