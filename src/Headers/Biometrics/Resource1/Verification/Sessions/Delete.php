<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Biometrics\Resource1\Verification\Sessions;

final class Delete extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'XSessionId',
    ];

    #[\SDKGenerator\Runtime\Wire('X-Session-Id')]
    public string $XSessionId;

    public function __construct(string $XSessionId)
    {
        $this->XSessionId = $XSessionId;
        $this->validateLevel('request');
    }
}
