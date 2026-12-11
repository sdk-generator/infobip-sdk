<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'queryFilter',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $queryFilter;

    public function __construct(string $queryFilter)
    {
        $this->queryFilter = $queryFilter;
        $this->validateLevel('request');
    }
}
