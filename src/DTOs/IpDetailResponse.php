<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IpDetailResponsePools, Strings};
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"ipAddresses":{"uniqueItems":true},"pools":{"uniqueItems":true}}}')]
final class IpDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $ip;

    #[Required, Items(min: 1)]
    public Strings $ipAddresses;

    #[Required, Items(min: 0)]
    public IpDetailResponsePools $pools;
}
