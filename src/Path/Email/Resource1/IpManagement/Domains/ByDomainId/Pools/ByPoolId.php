<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Email\Resource1\IpManagement\Domains\ByDomainId\Pools;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByPoolId extends UriParams
{
    #[Range(min: 1)]
    public int $domainId;

    public string $poolId;
}
