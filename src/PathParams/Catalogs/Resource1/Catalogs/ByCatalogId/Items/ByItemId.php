<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

final class ByItemId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'catalogId',
        'itemId',
    ];

    public int $catalogId;
    public int $itemId;

    public function __construct(int $catalogId, int $itemId)
    {
        $this->catalogId = $catalogId;
        $this->itemId = $itemId;
        $this->validateLevel('request');
    }
}
