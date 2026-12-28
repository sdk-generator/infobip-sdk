<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Catalogs\Resource1\Catalogs\ByCatalogId\Items;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public string $queryFilter;
}
