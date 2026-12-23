<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDetailResponsePools, Strings
};
use \SDKRuntime\Attributes\{Items, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"ipAddresses":{"uniqueItems":true},"pools":{"uniqueItems":true}}}')]
final class N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $ip;

    #[Required, Items(min: 1)]
    public Strings $ipAddresses;

    #[Required, Items(min: 0)]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDetailResponsePools $pools;
}
