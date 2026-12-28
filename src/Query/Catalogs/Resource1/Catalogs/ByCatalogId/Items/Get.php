<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $page;

    public string $queryFilter;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;
}
