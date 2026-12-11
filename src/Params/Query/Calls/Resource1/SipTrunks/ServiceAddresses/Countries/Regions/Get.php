<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\SipTrunks\ServiceAddresses\Countries\Regions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'countryCode',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $countryCode;

    public function __construct(string $countryCode)
    {
        $this->countryCode = $countryCode;
        $this->validateLevel('request');
    }
}
