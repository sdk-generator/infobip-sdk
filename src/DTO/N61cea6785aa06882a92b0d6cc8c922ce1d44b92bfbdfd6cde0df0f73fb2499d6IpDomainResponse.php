<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDomainResponsePools;
use \SDKRuntime\Attributes\{Items, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"pools":{"uniqueItems":true}}}')]
final class N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDomainResponse extends DTO
{
    #[Required, Range(min: 1)]
    public int $id;

    #[Required]
    public string $name;

    #[Required, Items(min: 0)]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6IpDomainResponsePools $pools;
}
