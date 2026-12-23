<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;

final class GetIpPoolsQuery extends QueryParams
{
    #[Length(min: 1, max: 100)]
    public string $name;
}
