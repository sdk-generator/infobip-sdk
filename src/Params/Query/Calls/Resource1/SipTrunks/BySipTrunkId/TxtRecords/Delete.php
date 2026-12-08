<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecords;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'fqdn',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'fqdn' => 'fqdn',
        ],
    ];

    public string $fqdn;

    public function __construct(string $fqdn)
    {
        $this->fqdn = $fqdn;
        $this->validateLevel('request');
    }
}
