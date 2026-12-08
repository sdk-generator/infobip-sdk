<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'queryFilter',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'queryFilter' => 'queryFilter',
        ],
    ];

    public string $queryFilter;

    public function __construct(string $queryFilter)
    {
        $this->queryFilter = $queryFilter;
        $this->validateLevel('request');
    }
}
