<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

use \SDKRuntime\Request\UriParams;

final class ByItemId extends UriParams
{
    public int $catalogId;

    public int $itemId;
}
