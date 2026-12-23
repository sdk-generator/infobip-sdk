<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class QueryFilterQuery extends QueryParams
{
    #[Required]
    public string $queryFilter;
}
