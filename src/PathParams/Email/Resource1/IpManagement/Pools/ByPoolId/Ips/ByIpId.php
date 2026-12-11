<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Email\Resource1\IpManagement\Pools\ByPoolId\Ips;

final class ByIpId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'ipId',
        'poolId',
    ];

    public string $ipId;
    public string $poolId;

    public function __construct(string $ipId, string $poolId)
    {
        $this->ipId = $ipId;
        $this->poolId = $poolId;
        $this->validateLevel('request');
    }
}
