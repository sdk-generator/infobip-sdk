<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IpPoolDetailResponseIps;
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"ips":{"uniqueItems":true}}}')]
final class IpPoolDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required, Items(min: 0)]
    public IpPoolDetailResponseIps $ips;

    #[Required]
    public string $name;
}
