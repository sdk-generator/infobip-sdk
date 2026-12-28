<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Email\Resource1\IpManagement\Pools;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Length(min: 1, max: 100)]
    public string $name;
}
