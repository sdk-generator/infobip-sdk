<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Messenger\Resource1\Audiences;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'adAccountId',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $adAccountId;

    public function __construct(string $adAccountId)
    {
        $this->adAccountId = $adAccountId;
        $this->validateLevel('request');
    }
}
