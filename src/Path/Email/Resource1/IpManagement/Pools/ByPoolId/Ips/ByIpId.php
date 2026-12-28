<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Email\Resource1\IpManagement\Pools\ByPoolId\Ips;

use \SDKRuntime\Request\UriParams;

final class ByIpId extends UriParams
{
    public string $ipId;

    public string $poolId;
}
