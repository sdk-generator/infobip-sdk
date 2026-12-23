<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpApiPoolIps;
use \SDKRuntime\Attributes\{Format, Items, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"ips":{"uniqueItems":true}}}')]
final class N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpApiPool extends DTO
{
    #[Required]
    public string $id;

    #[Required, Items(min: 0)]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpApiPoolIps $ips;

    #[Required]
    public string $name;

    #[Required, Format('int32'), Range(min: 0, max: 49)]
    public int $priority;
}
