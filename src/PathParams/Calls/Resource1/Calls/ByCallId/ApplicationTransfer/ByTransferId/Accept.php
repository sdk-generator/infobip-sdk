<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Calls\Resource1\Calls\ByCallId\ApplicationTransfer\ByTransferId;

final class Accept extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'callId',
        'transferId',
    ];

    public string $callId;
    public string $transferId;

    public function __construct(string $callId, string $transferId)
    {
        $this->callId = $callId;
        $this->transferId = $transferId;
        $this->validateLevel('request');
    }
}
